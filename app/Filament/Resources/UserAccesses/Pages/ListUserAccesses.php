<?php

namespace App\Filament\Resources\UserAccesses\Pages;

use App\Filament\Resources\UserAccesses\UserAccessResource;
use App\Models\UserAccess;
use Filament\Actions\Action;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;

class ListUserAccesses extends ListRecords
{
    protected static string $resource = UserAccessResource::class;

    protected function getHeaderActions(): array
    {
        return [
            \Filament\Actions\CreateAction::make(),

            // ✅ Bouton "Supprimer les licences inactives"
            Action::make('nettoyerLicencesInactives')
                ->label('Supprimer les licences inactives')
                ->icon('heroicon-o-trash')
                ->color('danger')
                ->requiresConfirmation()
                ->modalHeading('Supprimer les licences inactives')
                ->modalDescription('Cette action supprime les licences non activées depuis plus de 90 jours.')
                ->modalSubmitActionLabel('Oui, supprimer')
                ->action(function () {
                    $dateLimite = now()->subDays(90);

                    $query = UserAccess::where('is_active', true)
                        ->whereNull('machine_id')
                        ->whereNull('activated_at')
                        ->where('created_at', '<', $dateLimite);

                    $count = $query->count();

                    if ($count === 0) {
                        Notification::make()
                            ->title('Aucune licence inactive à supprimer')
                            ->info()
                            ->send();
                        return;
                    }

                    $query->delete();

                    Notification::make()
                        ->title("{$count} licence(s) inactive(s) supprimée(s)")
                        ->success()
                        ->send();
                }),

            // ✅ Bouton "Réinitialiser une machine"
            Action::make('reinitialiserMachine')
                ->label('Réinitialiser une machine')
                ->icon('heroicon-o-arrow-path')
                ->color('warning')
                ->form([
                    TextInput::make('license_key')
                        ->label('Code de licence')
                        ->required()
                        ->placeholder('GEST-XXXXXXXXXX'),
                ])
                ->action(function (array $data) {
                    $access = UserAccess::where('license_key', $data['license_key'])->first();

                    if (!$access) {
                        Notification::make()
                            ->title('Licence introuvable')
                            ->danger()
                            ->send();
                        return;
                    }

                    if (!$access->machine_id) {
                        Notification::make()
                            ->title('Cette licence n\'est pas encore activée')
                            ->warning()
                            ->send();
                        return;
                    }

                    $access->update([
                        'machine_id' => null,
                        'activated_at' => null,
                    ]);

                    Notification::make()
                        ->title("Licence {$access->license_key} réinitialisée")
                        ->success()
                        ->send();
                }),
        ];
    }
}