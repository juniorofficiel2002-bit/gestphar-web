<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\UserAccess;
use App\Notifications\LicenseActivated;
use App\Notifications\LicenseReset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;

class LicenseController extends Controller
{
    public function verifier(Request $request)
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'regex:/^GEST-[A-Z0-9]{10}$/'],
            'machineId' => 'required|string|min:8|max:64',
            'version' => 'nullable|string|max:20',
        ]);

        $code = strtoupper(trim($validated['code']));
        $machineId = trim($validated['machineId']);
        $version = $validated['version'] ?? 'unknown';

        Log::info('🔐 Vérification licence', [
            'code' => $code,
            'machineId' => substr($machineId, 0, 16) . '...',
            'version' => $version,
            'ip' => $request->ip(),
        ]);

        $access = UserAccess::where('license_key', $code)->first();

        if (!$access) {
            return response()->json([
                'success' => false,
                'message' => 'Code de licence introuvable. Vérifiez votre code ou contactez le support.',
            ], 404);
        }

        if (!$access->is_active) {
            return response()->json([
                'success' => false,
                'message' => 'Cette licence a été désactivée. Contactez le support.',
            ], 403);
        }

        if ($access->expires_at && $access->expires_at->isPast()) {
            return response()->json([
                'success' => false,
                'message' => 'Licence expirée le ' . $access->expires_at->format('d/m/Y') . '. Contactez le support pour renouveler.',
            ], 403);
        }

        if ($access->machine_id === null) {
            $access->update([
                'machine_id' => $machineId,
                'activated_at' => now(),
            ]);

            try {
                $user = $access->user;
                if ($user && $user->email) {
                    Notification::send($user, new LicenseActivated($access, $machineId));
                }
            } catch (\Exception $e) {
                Log::error('Erreur envoi email activation: ' . $e->getMessage());
            }
        } elseif ($access->machine_id === $machineId) {
            Log::info('♻️ Réinstallation sur même machine', ['code' => $code]);
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Cette licence est déjà activée sur un autre ordinateur. Rendez-vous sur notre site pour la réinitialiser, ou contactez le support.',
                'action' => 'reset_required',
                'reset_url' => url('/reinitialiser'),
            ], 403);
        }

        return response()->json([
            'success' => true,
            'message' => 'Licence valide',
            'licence' => [
                'code' => $access->license_key,
                'email' => $access->user->email ?? null,
                'dateExpiration' => $access->expires_at?->toIso8601String(),
                'statut' => 'active',
                'download_count' => $access->download_count,
                'max_downloads' => $access->max_downloads,
            ],
        ], 200);
    }

    public function reinitialiser(Request $request)
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'regex:/^GEST-[A-Z0-9]{10}$/'],
            'email' => 'required|email',
        ]);

        $code = strtoupper(trim($validated['code']));
        $email = strtolower(trim($validated['email']));

        $access = UserAccess::where('license_key', $code)->first();

        if (!$access) {
            return response()->json([
                'success' => false,
                'message' => 'Code de licence introuvable.',
            ], 404);
        }

        $user = $access->user;
        if (!$user || strtolower($user->email) !== $email) {
            return response()->json([
                'success' => false,
                'message' => 'L\'adresse email ne correspond pas à cette licence.',
            ], 403);
        }

        if ($access->reset_count >= $access->max_resets) {
            return response()->json([
                'success' => false,
                'message' => "Vous avez atteint la limite de {$access->max_resets} réinitialisations. Contactez le support.",
            ], 403);
        }

        if ($access->last_reset_at && $access->last_reset_at->diffInHours(now()) < 24) {
            $heuresRestantes = 24 - $access->last_reset_at->diffInHours(now());
            return response()->json([
                'success' => false,
                'message' => "Vous avez déjà réinitialisé cette licence récemment. Réessayez dans {$heuresRestantes} heures.",
            ], 429);
        }

        $access->update([
            'machine_id' => null,
            'reset_count' => $access->reset_count + 1,
            'last_reset_at' => now(),
        ]);

        try {
            Notification::send($user, new LicenseReset($access));
        } catch (\Exception $e) {
            Log::error('Erreur envoi email reset: ' . $e->getMessage());
        }

        return response()->json([
            'success' => true,
            'message' => 'Licence réinitialisée avec succès. Vous pouvez maintenant l\'activer sur votre nouvel ordinateur.',
            'reinitialisations_restantes' => $access->max_resets - $access->reset_count,
        ], 200);
    }
}