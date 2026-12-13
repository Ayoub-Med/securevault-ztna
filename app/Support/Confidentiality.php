<?php

namespace App\Support;

use App\Models\User;

class Confidentiality
{
    public const LEVELS = [
        'public_interne' => 1,
        'confidentiel' => 2,
        'direction' => 3,
    ];

    public const ROLE_MAX = [
        'employe' => 1,
        'manager' => 2,
        'admin' => 3,
    ];

    public static function maxFor(User $user): int
    {
        return self::ROLE_MAX[$user->role] ?? 0;
    }

    public static function allows(User $user, string $level): bool
    {
        return (self::LEVELS[$level] ?? PHP_INT_MAX) <= self::maxFor($user);
    }

    /** @return string[] niveaux que l'utilisateur peut voir / créer */
    public static function visibleLevels(User $user): array
    {
        return array_keys(array_filter(
            self::LEVELS,
            fn (int $rank) => $rank <= self::maxFor($user)
        ));
    }
}
