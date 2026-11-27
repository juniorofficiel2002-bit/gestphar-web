<?php

namespace App\Filament\Resources\Transactions\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class TransactionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('user_id')
                    ->required()
                    ->numeric(),
                TextInput::make('release_id')
                    ->required()
                    ->numeric(),
                TextInput::make('network')
                    ->required(),
                TextInput::make('sender_phone')
                    ->tel()
                    ->required(),
                TextInput::make('mpesa_reference')
                    ->required(),
                TextInput::make('amount_usd')
                    ->required()
                    ->numeric(),
                TextInput::make('status')
                    ->required()
                    ->default('pending'),
            ]);
    }
}
