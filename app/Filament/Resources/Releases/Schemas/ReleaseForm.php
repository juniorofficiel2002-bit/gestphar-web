<?php

namespace App\Filament\Resources\Releases\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class ReleaseForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('version')
                    ->required(),
                TextInput::make('title')
                    ->required(),
                Textarea::make('changelog')
                    ->columnSpanFull(),
                TextInput::make('price_usd')
                    ->required()
                    ->numeric(),
                TextInput::make('r2_file_path')
                    ->required(),
                TextInput::make('sha256_hash'),
                Toggle::make('is_published')
                    ->required(),
            ]);
    }
}
