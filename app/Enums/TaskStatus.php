<?php

declare(strict_types=1);

namespace App\Enums;

/**
 * Task workflow status — one per Kanban column.
 */
enum TaskStatus: string
{
    case Todo = 'todo';
    case InProgress = 'in_progress';
    case Review = 'review';
    case Done = 'done';

    public function column(): string
    {
        return $this->value;
    }

    public function label(): string
    {
        return match ($this) {
            self::Todo => 'هموندی',
            self::InProgress => 'در جریان',
            self::Review => 'بررسی',
            self::Done => 'تکمیل‌شده',
        };
    }

    /** DaisyUI color token used for the column header & badges. */
    public function accentClass(): string
    {
        return match ($this) {
            self::Todo => 'text-base-content/60',
            self::InProgress => 'text-primary',
            self::Review => 'text-secondary',
            self::Done => 'text-success',
        };
    }

    public function isTerminal(): bool
    {
        return $this === self::Done;
    }

    public static function fromValue(string $value): self
    {
        return self::from($value);
    }
}
