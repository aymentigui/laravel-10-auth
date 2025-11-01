<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{

    public function register(Request $r)
    {
        $data = $r->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8',
        ]);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
        ]);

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

        return response()->json(['message' => 'Code envoyé à votre email.'], 201);
    }

    public function login(Request $r)
    {
        $cred = $r->validate([
            'email' => 'required|email',
            'password' => 'required',
            'device_name' => 'nullable|string'  // pour nommer le token
        ]);

        if (!Auth::attempt(['email' => $cred['email'], 'password' => $cred['password']])) {
            return response()->json(['message' => 'Identifiants invalides'], 422);
        }

        $user = User::where('email', $cred['email'])->first();

        // Option: refuser login si email non vérifié
        // if (!$user->hasVerifiedEmail()) return response()->json(['message'=>'Email non vérifié'], 403);

        $token = $user->createToken($cred['device_name'] ?? 'api')->plainTextToken;

        return response()->json([
            'token' => $token,
            'user' => $user
        ]);
    }

    public function me(Request $r)
    {
        return $r->user();
    }

    public function logout(Request $r)
    {
        /** @var \Laravel\Sanctum\PersonalAccessToken|null $token */
        $token = $r->user()->currentAccessToken();
        if ($token) {
            $token->delete();
        }
        return response()->json(['message' => 'Déconnecté']);
    }

}
