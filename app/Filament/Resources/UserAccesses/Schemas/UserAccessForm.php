<?php

namespace App\Filament\Resources\UserAccesses\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class UserAccessForm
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
                TextInput::make('license_key')
                    ->required(),
                Toggle::make('is_active')
                    ->required(),
            ]);
    }
}
