<?php

namespace App\Filament\Auth;

use Filament\Auth\Pages\Login;
use Filament\Schemas\Schema;
use Filament\Forms\Components\View;

class CustomLogin extends Login
{
    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                ...parent::form($schema)->getComponents(),
                View::make('filament.auth.forgot-password-link'),
            ]);
    }
}