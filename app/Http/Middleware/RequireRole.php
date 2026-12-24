<?php

namespace App\Http\Middleware;

use App\Models\AuditLog;
use App\Support\Permissions;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Usage : ->middleware('role:admin')  ou  ->middleware('role:security.view')
 * Un argument sans point est un rôle ; avec un point, c'est une permission.
 */
class RequireRole
{
    public function handle(Request $request, Closure $next, string ...$rules): Response
    {
        $user = $request->user();
        $allowed = false;

        if ($user) {
            foreach ($rules as $rule) {
                $ok = str_contains($rule, '.')
                    ? Permissions::has($user, $rule)
                    : $user->role === $rule;
                if ($ok) {
                    $allowed = true;
                    break;
                }
            }
        }

        if (! $allowed) {
            AuditLog::record('denied', $user, null, [
                'reason' => 'role_required',
                'path' => $request->path(),
            ]);
            abort(403, 'Vous n\'avez pas la permission d\'ouvrir cette page.');
        }

        return $next($request);
    }
}
