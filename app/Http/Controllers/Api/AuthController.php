<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $credentials = $request->only('email', 'password');

        if (!Auth::attempt($credentials)) {
            return response()->json([
                'message' => 'Identifiants invalides',
            ], 401);
        }

        $user = Auth::user();
        
        if (!$user->is_active) {
            Auth::logout();
            return response()->json([
                'message' => 'Votre compte est désactivé. Contactez l\'administrateur.',
            ], 403);
        }

        $user->update(['last_login_at' => now()]);

        $token = $user->createToken('dentadz-api')->plainTextToken;

        return response()->json([
            'user' => $user->load('clinic'),
            'token' => $token,
            'redirect' => $this->getRedirectRoute($user),
        ]);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
        return response()->json(['message' => 'Déconnexion réussie']);
    }

    public function user(Request $request)
    {
        return response()->json($request->user()->load('assignedPatients'));
    }

    private function getRedirectRoute(User $user): string
    {
        return match ($user->role) {
            'admin' => '/dashboard',
            'dentist' => '/dashboard',
            'receptionist' => '/dashboard',
            'assistant' => '/dashboard',
            default => '/dashboard',
        };
    }
}