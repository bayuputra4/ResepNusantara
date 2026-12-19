<?php

namespace App\Services;

use App\Models\User;
use DomainException;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Illuminate\Support\Str;
use RuntimeException;
use UnexpectedValueException;

final class JwtTokenService
{
    private readonly string $secret;

    public function __construct()
    {
        $secret = config('jwt.secret');

        if (! is_string($secret) || $secret === '') {
            throw new RuntimeException('JWT_SECRET or APP_KEY must be configured.');
        }

        $this->secret = $secret;
    }

    public function issue(User $user): string
    {
        $issuedAt = time();

        return JWT::encode([
            'iss' => config('app.url'),
            'iat' => $issuedAt,
            'exp' => $issuedAt + ((int) config('jwt.ttl') * 60),
            'jti' => (string) Str::uuid(),
            'sub' => (string) $user->getKey(),
        ], $this->secret, 'HS256');
    }

    public function userFromToken(string $token): ?User
    {
        try {
            $payload = JWT::decode($token, new Key($this->secret, 'HS256'));
        } catch (DomainException|UnexpectedValueException) {
            return null;
        }

        if (
            ($payload->iss ?? null) !== config('app.url')
            || ! isset($payload->sub)
            || ! ctype_digit((string) $payload->sub)
        ) {
            return null;
        }

        return User::find($payload->sub);
    }
}
