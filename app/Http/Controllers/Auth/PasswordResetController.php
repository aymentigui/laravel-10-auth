<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Services\ProgressiveThrottle;
use Illuminate\Support\Facades\Mail;

class PasswordResetController extends Controller
{
    // 1️⃣ Demande du code de réinitialisation
    public function requestCode(Request $r, ProgressiveThrottle $throttle)
    {
        $r->validate(['email' => 'required|email']);
        $key = 'reset:' . strtolower($r->email);

        if (! $throttle->canAttempt($key)) {
            return response()->json([
                'message' => 'Trop de demandes. Réessayez plus tard.',
                'retry_after_seconds' => $throttle->remaining($key),
            ], 429);
        }

        $user = User::where('email', $r->email)->first();
        if (! $user) {
            // Ne pas révéler si l’email existe
            return response()->json(['message' => 'Si le compte existe, un code a été envoyé.']);
        }

        $code = random_int(100000, 999999);
        $user->password_reset_code = $code;
        $user->password_reset_expires_at = now()->addMinutes(15);
        $user->save();

        Mail::send('emails.reset-code', [
            'user' => $user,
            'code' => $code,
        ], function ($message) use ($user) {
            $message->to($user->email)
                    ->subject('🔑 Code de réinitialisation de mot de passe');
        });

        $throttle->hit($key);

        return response()->json(['message' => 'Code de réinitialisation envoyé']);
    }

    // 2️⃣ Validation du code et changement du mot de passe
    public function resetWithCode(Request $r, ProgressiveThrottle $throttle)
    {
        $data = $r->validate([
            'email' => 'required|email',
            'code' => 'required|string|size:6',
            'password' => 'required|confirmed|min:8',
        ]);

        $user = User::where('email', $data['email'])->first();
        if (! $user) {
            return response()->json(['message' => 'Utilisateur introuvable'], 404);
        }

        // 🔐 Clé de throttle spécifique pour les tentatives de code
        $key = 'reset-attempt:' . strtolower($user->email);

        // Bloqué pour trop de tentatives ?
        if (! $throttle->canAttempt($key)) {
            return response()->json([
                'message' => 'Trop de tentatives. Réessayez plus tard.',
                'retry_after_seconds' => $throttle->remaining($key),
            ], 429);
        }

        if (! $user->password_reset_code || $user->password_reset_code !== $data['code']) {
            // Tentative échouée => incrémente le compteur
            $throttle->hit($key);
            return response()->json(['message' => 'Code invalide'], 422);
        }

        if ($user->password_reset_expires_at < now()) {
            return response()->json(['message' => 'Code expiré'], 422);
        }

        // ✅ Code correct → reset OK
        $user->password = Hash::make($data['password']);
        $user->password_reset_code = null;
        $user->password_reset_expires_at = null;
        $user->save();

        // ✅ On réinitialise le compteur d’échecs
        $throttle->reset($key);

        // Invalide tous les anciens tokens Sanctum
        $user->tokens()->delete();

        return response()->json(['message' => 'Mot de passe réinitialisé avec succès']);
    }
}
