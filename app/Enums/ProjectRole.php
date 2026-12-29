<?php

declare(strict_types=1);

namespace App\Enums;

/**
 * Role of a user inside a project (drives policy decisions together with
 * Spatie permissions).
 */
enum ProjectRole: string
{
    case Owner = 'owner';
    case Manager = 'manager';
    case Member = 'member';

    public function label(): string
    {
        return match ($this) {
            self::Owner => 'مالک',
            self::Manager => 'مدیر',
            self::Member => 'اعضا',
        };
    }

    public function canManage(): bool
    {
        return $this === self::Owner || $this === self::Manager;
    }

    public function canAssign(): bool
    {
        return $this === self::Owner || $this === self::Manager;
    }

    public static function fromValue(string $value): self
    {
        return self::from($value);
    }
}
