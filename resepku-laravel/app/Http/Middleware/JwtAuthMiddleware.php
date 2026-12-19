<?php

namespace App\Http\Middleware;

use App\Services\JwtTokenService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class JwtAuthMiddleware
{
    public function __construct(private JwtTokenService $tokens) {}

    public function handle(Request $request, Closure $next): Response
    {
        $token = $request->bearerToken();

        if ($token === null) {
            return response()->json(['message' => 'Unauthenticated.'], 401);
        }

        $user = $this->tokens->userFromToken($token);

        if ($user === null) {
            return response()->json(['message' => 'Token is invalid.'], 401);
        }

        $request->setUserResolver(static fn () => $user);

        return $next($request);
    }
}
