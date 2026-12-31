<?php

declare(strict_types=1);

namespace App\Modules\Teams\Enums;

enum TeamRole: string
{
    case Owner = 'owner';
    case Admin = 'admin';
    case Member = 'member';

    public function canManageMembers(): bool
    {
        return $this !== self::Member;
    }

    /**
     * @return array<int, self>
     */
    public static function assignable(): array
    {
        return [self::Admin, self::Member];
    }

    /**
     * @return array<int, string>
     */
    public static function assignableValues(): array
    {
        return array_map(fn (self $role): string => $role->value, self::assignable());
    }
}
