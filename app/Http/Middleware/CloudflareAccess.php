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
        $requireJwt = ! app()->environment('local') || config('ztna.require_jwt');

        $email = $requireJwt
            ? $this->emailFromJwt($request)
            : $this->emailFromHeaderOrDev($request);

        $email = Str::lower(trim($email));
        $isConfigAdmin = in_array($email, config('ztna.admin_emails'), true);

        $user = User::where('email', $email)->first();
        $created = false;

        if (! $user) {
            // Premier passage : le compte est créé mais doit être approuvé (sauf administrateurs déclarés)
            $user = new User();
            $user->forceFill([
                'email' => $email,
                'name' => Str::before($email, '@'),
                'role' => $isConfigAdmin ? 'admin' : 'employe',
                'status' => $isConfigAdmin ? 'active' : 'pending',
            ])->save();
            $created = true;
        } elseif ($isConfigAdmin && ($user->role !== 'admin' || $user->status !== 'active')) {
            // Les administrateurs déclarés dans la configuration ne peuvent jamais être verrouillés dehors
            $user->forceFill(['role' => 'admin', 'status' => 'active'])->save();
        }

        if ($user->status === 'disabled') {
            AuditLog::record('denied', $user, null, ['reason' => 'account_disabled']);
            abort(403, 'Votre compte a été désactivé par un administrateur.');
        }

        if (! Auth::check() || Auth::id() !== $user->id) {
            Auth::login($user);
            $request->session()->regenerate();
            $user->forceFill(['last_login_at' => now()])->save();

            if ($created) {
                AuditLog::record('signup', $user, null, ['status' => $user->status]);
            }
            AuditLog::record('login', $user);
        }

        if ($user->status === 'pending' && ! $request->routeIs('pending')) {
            return redirect()->route('pending');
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

        // Mode développement uniquement : identité choisie via /dev/as/{email}, sinon ZTNA_DEV_EMAIL
        if (! $email && app()->environment('local')) {
            $email = $request->cookie('dev_email') ?: config('ztna.dev_email');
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
