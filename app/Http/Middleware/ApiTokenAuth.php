<?php

namespace App\Http\Middleware;

use App\Models\ApiToken;
use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ApiTokenAuth
{
    public function handle(Request $request, Closure $next): Response
    {
        $plainToken = $request->bearerToken();

        if (! $plainToken) {
            return response()->json([
                'message' => 'No autenticado'
            ], 401);
        }

        $hashedToken = hash('sha256', $plainToken);

        $apiToken = ApiToken::where('token_hash', $hashedToken)->first();

        if (! $apiToken) {
            return response()->json([
                'message' => 'Token inválido'
            ], 401);
        }

        if (! empty($apiToken->expires_at) && now()->gt($apiToken->expires_at)) {
            return response()->json([
                'message' => 'Token expirado'
            ], 401);
        }

        $user = User::find($apiToken->user_id);

        if (! $user) {
            return response()->json([
                'message' => 'Usuario no encontrado'
            ], 401);
        }

        $apiToken->last_used_at = now();
        $apiToken->save();

        $request->attributes->set('api_token', $apiToken);
        $request->setUserResolver(fn () => $user);

        return $next($request);
    }
}