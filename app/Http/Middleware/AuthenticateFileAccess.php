<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Laravel\Sanctum\PersonalAccessToken;
use Symfony\Component\HttpFoundation\Response;

/**
 * Cetak/unduh dibuka lewat window.open sehingga tidak bisa mengirim header
 * Authorization. Token Sanctum diterima dari query ?token= dan tidak pernah
 * dipakai untuk request tulis.
 */
class AuthenticateFileAccess
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user()) {
            $plain = $request->query('token');
            $token = is_string($plain) ? PersonalAccessToken::findToken($plain) : null;

            abort_unless($token?->tokenable, 401);

            auth('sanctum')->setUser($token->tokenable);
            auth()->setUser($token->tokenable);
        }

        $response = $next($request);
        $response->headers->set('Referrer-Policy', 'no-referrer');

        return $response;
    }
}
