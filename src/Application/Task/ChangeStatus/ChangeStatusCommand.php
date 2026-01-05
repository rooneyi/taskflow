<?php

namespace App\Application\Task\ChangeTaskStatus;

use App\Enum\TaskStatus;

final class ChangeTaskStatusCommand
{
    public function __construct(
        public readonly int $taskId,
        public readonly TaskStatus $status,
    ) {
    }
}
