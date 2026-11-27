<?php

namespace App\Filament\Resources\Transactions\Tables;

use App\Models\UserAccess;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class TransactionsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('user.name')
                    ->label('Client')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('release.version')
                    ->label('Version')
                    ->badge()
                    ->sortable(),
                TextColumn::make('network')
                    ->label('Réseau')
                    ->searchable(),
                TextColumn::make('sender_phone')
                    ->label('Téléphone')
                    ->searchable(),
                TextColumn::make('mpesa_reference')
                    ->label('Réf. SMS M-Pesa')
                    ->copyable()
                    ->searchable(),
                TextColumn::make('amount_usd')
                    ->label('Montant')
                    ->money('USD')
                    ->sortable(),
                TextColumn::make('status')
                    ->label('Statut')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'pending' => 'warning',
                        'approved' => 'success',
                        'rejected' => 'danger',
                        default => 'gray',
                    })
                    ->searchable(),
                TextColumn::make('created_at')
                    ->label('Date')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                //
            ])
            ->recordActions([
                Action::make('approve')
                    ->label('Valider & Débloquer')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->requiresConfirmation()
                    ->modalHeading('Confirmer la réception sur M-Pesa ?')
                    ->modalDescription('Cette action générera la clé de licence et débloquera immédiatement le téléchargement de 900 Mo pour ce client.')
                    ->visible(fn ($record) => $record->status === 'pending')
                    ->action(function ($record) {
                        // 1. Marque la transaction comme approuvée
                        $record->update(['status' => 'approved']);

                        // 2. Génère la clé de licence et débloque le téléchargement
                        UserAccess::updateOrCreate(
                            [
                                'user_id' => $record->user_id,
                                'release_id' => $record->release_id,
                            ],
                            [
                                'license_key' => 'GEST-' . strtoupper(Str::random(10)),
                                'is_active' => true,
                            ]
                        );

                        Notification::make()
                            ->title('Paiement validé et logiciel débloqué !')
                            ->success()
                            ->send();
                    }),
                ViewAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
