<?php

namespace App\Http\Middleware;

use App\Models\AuditLog;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RequireRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user || ! in_array($user->role, $roles, true)) {
            AuditLog::record('denied', $user, null, [
                'reason' => 'role_required',
                'path' => $request->path(),
            ]);
            abort(403, 'Rôle insuffisant.');
        }

        return $next($request);
    }
}
