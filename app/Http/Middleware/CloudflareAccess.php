<?php

namespace App\Http\Middleware;

use App\Models\AuditLog;
use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

class CloudflareAccess
{
    public function handle(Request $request, Closure $next): Response
    {
        $email = $request->header('Cf-Access-Authenticated-User-Email');

        // Mode dev : seulement en local, jamais en production
        if (! $email && app()->environment('local') && config('ztna.dev_email')) {
            $email = config('ztna.dev_email');
        }

        $email = $email ? Str::lower(trim($email)) : null;

        if (! $email || ! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            AuditLog::record('denied', null, null, ['reason' => 'no_identity']);
            abort(403, 'Accès refusé : identité Cloudflare Access absente.');
        }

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
}
