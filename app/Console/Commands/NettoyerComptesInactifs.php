<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class NettoyerComptesInactifs extends Command
{
    protected $signature = 'users:nettoyer-inactifs {--jours=90 : Nombre de jours d\'inactivité} {--dry-run : Afficher sans supprimer}';
    protected $description = 'Supprime les comptes utilisateurs inactifs (non-admin) depuis X jours';

    public function handle()
    {
        $jours = (int) $this->option('jours');
        $dryRun = $this->option('dry-run');
        $dateLimite = now()->subDays($jours);

        $query = User::where('is_admin', false)
            ->where(function ($q) use ($dateLimite) {
                $q->where('last_login_at', '<', $dateLimite)
                  ->orWhere(function ($q2) use ($dateLimite) {
                      $q2->whereNull('last_login_at')
                         ->where('created_at', '<', $dateLimite);
                  });
            });

        $count = $query->count();

        if ($count === 0) {
            $this->info("✅ Aucun compte inactif depuis plus de {$jours} jours.");
            return 0;
        }

        $this->warn("⚠️  {$count} compte(s) inactif(s) depuis plus de {$jours} jours :");

        foreach ($query->get() as $user) {
            $derniereActivite = $user->last_login_at ?? $user->created_at;
            $this->line("  - {$user->email} (dernière activité : {$derniereActivite->format('d/m/Y')})");
        }

        if ($dryRun) {
            $this->info("🔍 Mode dry-run : aucune suppression effectuée.");
            return 0;
        }

        if (!$this->confirm("Supprimer ces {$count} compte(s) ?", false)) {
            $this->info("Annulé.");
            return 0;
        }

        $query->delete();
        $this->info("✅ {$count} compte(s) supprimé(s).");

        return 0;
    }
}