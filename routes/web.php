<?php

use App\Http\Controllers\LicenseResetController;
use Illuminate\Support\Facades\Route;

// ============================================
// ROUTES PUBLIQUES (sans authentification)
// ============================================

// Page d'accueil → redirige vers login ou dashboard
Route::get('/', function () {
    return auth()->check()
        ? redirect('/dashboard')
        : redirect('/login');
});

// Page de réinitialisation de licence (publique)
Route::get('/reinitialiser', [LicenseResetController::class, 'show'])
    ->name('licence.reset');

// ============================================
// ROUTES AUTHENTIFIÉES (Fortify gère login/register)
// ============================================

Route::middleware(['auth'])->group(function () {
    // Dashboard client
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Déconnexion (gérée par Fortify, mais on garde la route)
    Route::post('/logout', function () {
        auth()->logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();
        return redirect('/');
    })->name('logout');
});

// ============================================
// ROUTES ADMIN (Filament gère /admin automatiquement)
// ============================================
// Rien à ajouter ici, Filament gère ses propres routes