<?php

namespace App\Http\Middleware;

use App\Models\PersonalAccessToken;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AuthenticateWithApiToken
{
    public function handle(Request $request, Closure $next): Response
    {
        $token = $request->bearerToken() ?: $request->input('api_token');

        if (!$token) {
            return response()->json([
                'message' => 'Unauthenticated.',
            ], 401);
        }

        $hashedToken = hash('sha256', $token);
        $tokenRecord = PersonalAccessToken::where('token', $hashedToken)->first();

        if (!$tokenRecord) {
            return response()->json([
                'message' => 'Unauthenticated.',
            ], 401);
        }

        if ($tokenRecord->expires_at && $tokenRecord->expires_at->isPast()) {
            return response()->json([
                'message' => 'Unauthenticated.',
            ], 401);
        }

        $user = $tokenRecord->tokenable;

        if (!$user) {
            return response()->json([
                'message' => 'Unauthenticated.',
            ], 401);
        }

        $tokenRecord->update(['last_used_at' => now()]);
        $user->withAccessToken($tokenRecord);

        $request->setUserResolver(fn () => $user);
        Auth::setUser($user);

        return $next($request);
    }
}
