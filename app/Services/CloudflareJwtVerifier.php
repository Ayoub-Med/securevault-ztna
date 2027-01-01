<?php

namespace App\Services;

use Firebase\JWT\JWK;
use Firebase\JWT\JWT;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class CloudflareJwtVerifier
{
    private const JWKS_CACHE_KEY = 'cf_access_jwks';
    private const REFRESH_LIMIT_SECONDS = 60;

    public function verify(string $jwt): array
    {
        $team = config('ztna.team_domain');
        $aud = config('ztna.aud');

        if (! $team || ! $aud) {
            throw new RuntimeException('Cloudflare Access non configuré (team_domain / aud).');
        }

        $issuer = 'https://'.$team;
        $cacheKey = $this->jwksCacheKey($issuer);
        $hadCachedKeys = Cache::has($cacheKey);
        $keys = $this->keys($issuer);
        $kid = $this->keyId($jwt);

        if ($kid !== null && ! array_key_exists($kid, $keys) && $hadCachedKeys) {
            $refreshKey = 'cf_access_jwks_refresh:'.hash('sha256', $issuer);

            if (Cache::add($refreshKey, true, self::REFRESH_LIMIT_SECONDS)) {
                Cache::forget($cacheKey);
                $keys = $this->keys($issuer);
            }
        }

        $payload = $this->decode($jwt, $keys);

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
        $jwks = Cache::remember($this->jwksCacheKey($issuer), 3600, function () use ($issuer) {
            return Http::timeout(5)
                ->get($issuer.'/cdn-cgi/access/certs')
                ->throw()
                ->json();
        });

        return JWK::parseKeySet($jwks, 'RS256');
    }

    private function keyId(string $jwt): ?string
    {
        $segments = explode('.', $jwt);

        if (count($segments) !== 3) {
            return null;
        }

        try {
            $header = JWT::jsonDecode(JWT::urlsafeB64Decode($segments[0]));
        } catch (\Throwable $e) {
            return null;
        }

        return is_object($header) && isset($header->kid) && is_string($header->kid)
            ? $header->kid
            : null;
    }

    private function jwksCacheKey(string $issuer): string
    {
        return self::JWKS_CACHE_KEY.':'.hash('sha256', $issuer);
    }
}
