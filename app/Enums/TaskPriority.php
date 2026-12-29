<?php

declare(strict_types=1);

namespace App\Enums;

/**
 * Task priority.
 */
enum TaskPriority: string
{
    case Low = 'low';
    case Medium = 'medium';
    case High = 'high';
    case Critical = 'critical';

    public function label(): string
    {
        return match ($this) {
            self::Low => 'کم',
            self::Medium => 'متوسط',
            self::High => 'بالا',
            self::Critical => 'فوق‌أولویت',
        };
    }

    /** DaisyUI badge class for the priority tag on Kanban cards. */
    public function badgeClass(): string
    {
        return match ($this) {
            self::Low => 'badge badge-ghost badge-sm text-base-content/60',
            self::Medium => 'badge badge-ghost badge-sm',
            self::High => 'badge badge-warning badge-sm',
            self::Critical => 'badge badge-error badge-sm',
        };
    }

    /** Numeric weight — higher means more urgent (used by sorting & feeds). */
    public function weight(): int
    {
        return match ($this) {
            self::Low => 1,
            self::Medium => 2,
            self::High => 3,
            self::Critical => 4,
        };
    }

    public static function fromValue(string $value): self
    {
        return self::from($value);
    }
}
