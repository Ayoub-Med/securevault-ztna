<?php

namespace App\Http\Middleware;

use App\Models\AuditLog;
use App\Models\User;
use App\Services\CloudflareJwtVerifier;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

class CloudflareAccess
{
    public function __construct(private CloudflareJwtVerifier $verifier)
    {
    }

    public function handle(Request $request, Closure $next): Response
    {
        $email = config('ztna.require_jwt')
            ? $this->emailFromJwt($request)
            : $this->emailFromHeaderOrDev($request);

        $email = Str::lower(trim($email));

        $user = User::firstOrCreate(
            ['email' => $email],
            [
                'name' => Str::before($email, '@'),
                'role' => in_array($email, config('ztna.admin_emails'), true) ? 'admin' : 'employe',
            ]
        );

        if (! Auth::check() || Auth::id() !== $user->id) {
            Auth::login($user);
            $request->session()->regenerate();
            $user->forceFill(['last_login_at' => now()])->save();
            AuditLog::record('login', $user);
        }

        return $next($request);
    }

    private function emailFromJwt(Request $request): string
    {
        $token = $request->header('Cf-Access-Jwt-Assertion');

        if (! $token) {
            $this->deny('missing_jwt');
        }

        try {
            $payload = $this->verifier->verify($token);
        } catch (\Throwable $e) {
            $this->deny('invalid_jwt');
        }

        return $payload['email'];
    }

    private function emailFromHeaderOrDev(Request $request): string
    {
        $email = $request->header('Cf-Access-Authenticated-User-Email');

        if (! $email && app()->environment('local')) {
            $email = config('ztna.dev_email');
        }

        if (! $email || ! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->deny('no_identity');
        }

        return $email;
    }

    private function deny(string $reason): never
    {
        AuditLog::record('denied', null, null, ['reason' => $reason]);
        abort(403, 'Accès refusé.');
    }
}
