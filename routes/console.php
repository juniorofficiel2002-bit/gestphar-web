<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// ✅ Nettoyer les comptes inactifs tous les jours à 3h du matin
Schedule::command('users:nettoyer-inactifs --jours=90')
    ->dailyAt('03:00')
    ->withoutOverlapping();