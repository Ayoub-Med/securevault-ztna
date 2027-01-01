<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\User;
use App\Support\Confidentiality;
use App\Support\Permissions;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $users = User::query()
            ->orderByRaw("CASE status WHEN 'pending' THEN 0 WHEN 'active' THEN 1 WHEN 'disabled' THEN 2 ELSE 3 END")
            ->orderBy('email')
            ->paginate(20)
            ->withQueryString();

        return view('users.index', [
            'user' => $request->user(),
            'users' => $users,
            'counts' => [
                'pending' => User::where('status', 'pending')->count(),
                'active' => User::where('status', 'active')->count(),
                'disabled' => User::where('status', 'disabled')->count(),
            ],
        ]);
    }

    public function update(Request $request, User $target)
    {
        $actor = $request->user();

        $data = $request->validate([
            'action' => ['nullable', Rule::in(['save', 'approve', 'disable', 'enable'])],
            'role' => ['nullable', Rule::in(array_keys(Confidentiality::ROLE_LABELS))],
            'permissions' => ['nullable', 'array'],
            'permissions.*' => [Rule::in(array_keys(Permissions::LABELS))],
        ]);

        $action = $data['action'] ?? 'save';
        $isSelf = $actor->id === $target->id;
        $isConfigAdmin = in_array($target->email, config('ztna.admin_emails'), true);
        $locked = $isSelf || $isConfigAdmin;

        $changes = [];

        // Rôle (jamais pour soi-même ni pour un admin déclaré dans la configuration)
        if (! $locked && ! empty($data['role']) && $data['role'] !== $target->role) {
            $changes['role'] = [$target->role, $data['role']];
            $target->role = $data['role'];
        }

        // Droits supplémentaires (ceux du rôle sont automatiques et ne sont pas stockés)
        if (! $locked && $request->has('_perm_form')) {
            $extras = array_values(array_diff(
                array_unique($data['permissions'] ?? []),
                Permissions::fromRole($target->role)
            ));
            $before = Permissions::extras($target);
            sort($extras);
            sort($before);
            if ($extras !== $before) {
                $changes['permissions'] = [$before, $extras];
            }
            $target->permissions = $extras ? json_encode($extras) : null;
        }

        // Statut
        $newStatus = match ($action) {
            'approve', 'enable' => 'active',
            'disable' => 'disabled',
            default => $target->status,
        };

        if ($newStatus !== $target->status) {
            if ($newStatus === 'disabled' && $locked) {
                return back()->withErrors(['Vous ne pouvez pas désactiver ce compte.']);
            }
            $changes['status'] = [$target->status, $newStatus];
            $target->status = $newStatus;
        }

        if ($changes) {
            $target->save();
            AuditLog::record('user_update', $actor, null, ['target' => $target->email, 'changes' => $changes]);
        }

        $message = match ($action) {
            'approve' => $target->email.' a été approuvé.',
            'disable' => $target->email.' a été désactivé.',
            'enable' => $target->email.' a été réactivé.',
            default => $changes ? 'Modifications enregistrées.' : 'Aucun changement.',
        };

        return redirect()->route('users.index')->with('status', $message);
    }
}
