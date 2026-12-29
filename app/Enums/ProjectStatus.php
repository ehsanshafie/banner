<?php

declare(strict_types=1);

namespace App\Enums;

/**
 * Lifecycle status of a project.
 */
enum ProjectStatus: string
{
    case Planning = 'planning';
    case Active = 'active';
    case Completed = 'completed';
    case Cancelled = 'cancelled';

    public function label(): string
    {
        return match ($this) {
            self::Planning => 'برنامه‌ریزی',
            self::Active => 'در جریان',
            self::Completed => 'تکمیل‌شده',
            self::Cancelled => 'تعطیل‌شده',
        };
    }

    /** Classes for DaisyUI badges (works in both light & dark). */
    public function badgeClass(): string
    {
        return match ($this) {
            self::Planning => 'badge badge-ghost',
            self::Active => 'badge badge-primary',
            self::Completed => 'badge badge-success',
            self::Cancelled => 'badge badge-ghost text-base-content/40',
        };
    }

    public static function fromValue(string $value): self
    {
        return self::from($value);
    }
}
