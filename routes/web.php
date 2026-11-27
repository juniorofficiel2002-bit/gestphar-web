<?php

use App\Models\Release;
use App\Models\Transaction;
use App\Models\UserAccess;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

Route::view('/', 'home')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    // Espace Client (Liste des versions, statut des paiements et téléchargements)
    Route::get('/dashboard', function () {
        $releases = Release::where('is_published', true)->latest()->get();
        $userAccesses = UserAccess::where('user_id', auth()->id())
            ->where('is_active', true)
            ->pluck('license_key', 'release_id');
        $pendingTransactions = Transaction::where('user_id', auth()->id())
            ->where('status', 'pending')
            ->pluck('mpesa_reference', 'release_id');

        return view('dashboard', compact('releases', 'userAccesses', 'pendingTransactions'));
    })->name('dashboard');

    // Soumission d'une référence SMS M-Pesa par le client
    Route::post('/releases/{release}/pay', function (Request $request, Release $release) {
        $validated = $request->validate([
            'network' => 'required|string|max:50',
            'sender_phone' => 'required|string|max:30',
            'mpesa_reference' => 'required|string|max:100|unique:transactions,mpesa_reference',
        ], [
            'mpesa_reference.unique' => 'Cette référence SMS M-Pesa a déjà été utilisée.',
        ]);

        Transaction::create([
            'user_id' => auth()->id(),
            'release_id' => $release->id,
            'network' => $validated['network'],
            'sender_phone' => $validated['sender_phone'],
            'mpesa_reference' => strtoupper(trim($validated['mpesa_reference'])),
            'amount_usd' => $release->price_usd,
            'status' => 'pending',
        ]);

        return back()->with('status', 'Votre référence M-Pesa a bien été envoyée ! Validation en cours.');
    })->name('releases.pay');

    // Téléchargement sécurisé du fichier .exe (900 Mo) depuis Cloudflare R2
    Route::get('/releases/{release}/download', function (Release $release) {
        $hasAccess = UserAccess::where('user_id', auth()->id())
            ->where('release_id', $release->id)
            ->where('is_active', true)
            ->exists();

        if (! $hasAccess) {
            abort(403, 'Accès refusé : paiement non validé.');
        }

        // Lien privé temporaire valable 2 heures (120 minutes)
        $temporaryUrl = Storage::disk('r2')->temporaryUrl(
            $release->r2_file_path,
            now()->addMinutes(120),
            [
                'ResponseContentDisposition' => 'attachment; filename="' . basename($release->r2_file_path) . '"',
            ]
        );

        return redirect()->away($temporaryUrl);
    })->name('releases.download');
});

require __DIR__.'/settings.php';
