<?php

namespace App\Support;

class Permissions
{
    public const LABELS = [
        'documents.upload' => 'Déposer des documents',
        'documents.delete' => 'Supprimer des documents',
        'security.view' => 'Voir le tableau de bord sécurité',
        'audit.view' => "Consulter le journal d'audit",
    ];

    /** Droits donnés d'office par chaque rôle (ouvrir et télécharger reste possible pour tout compte actif). */
    public const ROLE_DEFAULTS = [
        'employe' => [],
        'manager' => ['documents.upload', 'documents.delete', 'security.view'],
        'admin' => ['documents.upload', 'documents.delete', 'security.view', 'audit.view'],
    ];

    public static function fromRole(?string $role): array
    {
        return self::ROLE_DEFAULTS[$role] ?? [];
    }

    /** Droits supplémentaires accordés à la main (hors rôle). */
    public static function extras($user): array
    {
        $raw = $user->permissions ?? null;
        if (is_string($raw)) {
            $raw = json_decode($raw, true);
        }

        return is_array($raw) ? array_values(array_intersect($raw, array_keys(self::LABELS))) : [];
    }

    public static function has($user, string $permission): bool
    {
        if (! $user) {
            return false;
        }
        if (($user->role ?? null) === 'admin') {
            return true;
        }

        return in_array($permission, self::fromRole($user->role ?? null), true)
            || in_array($permission, self::extras($user), true);
    }
}
