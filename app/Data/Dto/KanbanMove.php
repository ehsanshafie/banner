<?php

declare(strict_types=1);

namespace App\Data\Dto;

use App\Enums\TaskStatus;

/**
 * Read-only DTO describing a drag & drop move on the Kanban board.
 */
final readonly class KanbanMove
{
    public function __construct(
        public string $taskId,
        public TaskStatus $toStatus,
        public int $newPosition,
    ) {
    }
}
