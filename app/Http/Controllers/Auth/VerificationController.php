<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Services\ProgressiveThrottle;

class VerificationController extends Controller
{
    public function verifyCode(Request $r, ProgressiveThrottle $throttle)
    {
        $data = $r->validate([
            'email' => 'required|email',
            'code' => 'required|string|size:6',
        ]);

        $user = User::where('email', $data['email'])->first();

        if (! $user) {
            return response()->json(['message' => 'Utilisateur introuvable'], 404);
        }

        // clé de sécurité spécifique à cet utilisateur
        $key = 'verify-attempt:' . strtolower($user->email);

        // Vérifie s’il est temporairement bloqué
        if (! $throttle->canAttempt($key)) {
            return response()->json([
                'message' => 'Trop de tentatives, réessayez plus tard.',
                'retry_after_seconds' => $throttle->remaining($key),
            ], 429);
        }

        if ($user->hasVerifiedEmail()) {
            return response()->json(['message' => 'Déjà vérifié'], 200);
        }

        if ($user->verification_expires_at < now()) {
            return response()->json(['message' => 'Code expiré'], 422);
        }

        if ($user->verification_code !== $data['code']) {
            // tentative ratée => compte la tentative
            $throttle->hit($key);
            return response()->json(['message' => 'Code invalide'], 422);
        }

        // ✅ Si c’est le bon code → succès
        $user->markEmailAsVerified();
        $user->verification_code = null;
        $user->verification_expires_at = null;
        $user->save();

        // 🔄 Réinitialise le compteur des tentatives
        $throttle->reset($key);

        return response()->json(['message' => 'Email vérifié avec succès']);
    }


    public function resend(Request $r, ProgressiveThrottle $throttle)
    {
        $r->validate(['email' => 'required|email']);
        $key = 'verify:' . strtolower($r->email);

        $user = User::where('email', $r->email)->first();
        if (! $user) {
            return response()->json(['message' => 'Si le compte existe, un code a été envoyé.']);
        }

        if (! $throttle->canAttempt($key)) {
            return response()->json([
                'message' => 'Trop de tentatives, réessayez plus tard.',
                'retry_after_seconds' => $throttle->remaining($key),
            ], 429);
        }

        // Nouveau code
        // Génère le code 6 chiffres
        $code = random_int(100000, 999999);
        $user->verification_code = $code;
        $user->verification_expires_at = now()->addMinutes(15);
        $user->save();

        // Envoie le mail
        \Illuminate\Support\Facades\Mail::send('emails.verify-code', [
            'user' => $user,
            'code' => $code,
        ], function ($message) use ($user) {
            $message->to($user->email)
                    ->subject('🔐 Vérifiez votre compte sur ' . config('app.name'));
        });
        $throttle->hit($key);

        return response()->json(['message' => 'Nouveau code envoyé à votre email.']);
    }
}
