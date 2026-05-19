<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Kreait\Firebase\Contract\Auth as FirebaseAuth;

class FirebaseAuthController extends Controller
{
    public function authenticate(Request $request)
    {
        $request->validate([
            'id_token' => 'required|string',
        ]);

        try {
            $auth = app(FirebaseAuth::class);
            $verifiedIdToken = $auth->verifyIdToken($request->id_token);

            $uid = $verifiedIdToken->claims()->get('sub');
            $email = $verifiedIdToken->claims()->get('email');
            $name = $verifiedIdToken->claims()->get('name', 'User');
            $avatar = $verifiedIdToken->claims()->get('picture');

            $user = User::where('firebase_uid', $uid)->first();

            if (! $user) {
                // Check if user exists with same email
                $user = User::where('email', $email)->first();

                if ($user) {
                    $user->update([
                        'firebase_uid' => $uid,
                        'avatar' => $avatar,
                    ]);
                } else {
                    $user = User::create([
                        'name' => $name,
                        'email' => $email,
                        'firebase_uid' => $uid,
                        'avatar' => $avatar,
                        'role' => 'customer',
                        'email_verified_at' => now(),
                    ]);
                }
            }

            Auth::login($user, true);

            return response()->json(['status' => 'ok']);

        } catch (\Throwable $e) {
            Log::error('Firebase auth error', ['error' => $e->getMessage()]);

            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 401);
        }
    }
}
