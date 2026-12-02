<?php

namespace App\Filament\Resources\Users\Pages;

use App\Filament\Resources\Users\UserResource;
use App\Models\User;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;

class ListUsers extends ListRecords
{
    protected static string $resource = UserResource::class;

    protected function getHeaderActions(): array
    {
        return [
            \Filament\Actions\CreateAction::make(),

            // ✅ Bouton "Supprimer les comptes inactifs"
            Action::make('nettoyerInactifs')
                ->label('Supprimer les comptes inactifs')
                ->icon('heroicon-o-trash')
                ->color('danger')
                ->requiresConfirmation()
                ->modalHeading('Supprimer les comptes inactifs')
                ->modalDescription('Cette action supprime les comptes non-admin sans activité depuis 90 jours.')
                ->modalSubmitActionLabel('Oui, supprimer')
                ->action(function () {
                    $dateLimite = now()->subDays(90);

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
                        Notification::make()
                            ->title('Aucun compte inactif à supprimer')
                            ->info()
                            ->send();
                        return;
                    }

                    $query->delete();

                    Notification::make()
                        ->title("{$count} compte(s) inactif(s) supprimé(s)")
                        ->success()
                        ->send();
                }),
        ];
    }
}