<?php

namespace App\Services;

use Firebase\JWT\JWK;
use Firebase\JWT\JWT;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class CloudflareJwtVerifier
{
    private const CACHE_KEY = 'cf_access_jwks';

    public function verify(string $jwt): array
    {
        $team = config('ztna.team_domain');
        $aud = config('ztna.aud');

        if (! $team || ! $aud) {
            throw new RuntimeException('Cloudflare Access non configuré (team_domain / aud).');
        }

        $issuer = 'https://'.$team;

        try {
            $payload = $this->decode($jwt, $this->keys($issuer));
        } catch (\Throwable $e) {
            // Rotation de clés possible : on vide le cache et on réessaie une fois
            Cache::forget(self::CACHE_KEY);
            $payload = $this->decode($jwt, $this->keys($issuer));
        }

        if (($payload['iss'] ?? null) !== $issuer) {
            throw new RuntimeException('Issuer invalide.');
        }

        if (! in_array($aud, (array) ($payload['aud'] ?? []), true)) {
            throw new RuntimeException('Audience invalide.');
        }

        if (empty($payload['email']) || ! filter_var($payload['email'], FILTER_VALIDATE_EMAIL)) {
            throw new RuntimeException('Email absent du JWT.');
        }

        return $payload;
    }

    private function decode(string $jwt, array $keys): array
    {
        JWT::$leeway = 30;

        return (array) JWT::decode($jwt, $keys);
    }

    private function keys(string $issuer): array
    {
        $jwks = Cache::remember(self::CACHE_KEY, 3600, function () use ($issuer) {
            return Http::timeout(5)
                ->get($issuer.'/cdn-cgi/access/certs')
                ->throw()
                ->json();
        });

        return JWK::parseKeySet($jwks, 'RS256');
    }
}
