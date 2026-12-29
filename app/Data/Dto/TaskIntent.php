<?php

declare(strict_types=1);

namespace App\Data\Dto;

use App\Enums\TaskPriority;
use DateTimeImmutable;

/**
 * Read-only DTO representing an intent extracted from natural language,
 * e.g. "فردا جلسه با تیم بازاریابی" →
 * title: جلسه با تیم بازاریابی, due: tomorrow, priority: medium.
 */
final readonly class TaskIntent
{
    public function __construct(
        public string $title,
        public ?string $description = null,
        public ?TaskPriority $priority = null,
        public ?DateTimeImmutable $dueDate = null,
        public ?string $assigneeName = null,
        public array $warnings = [],
    ) {
    }

    public function hasWarnings(): bool
    {
        return $this->warnings !== [];
    }
}
