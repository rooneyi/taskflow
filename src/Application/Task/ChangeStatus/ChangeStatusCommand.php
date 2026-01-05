<?php

namespace App\Application\Task\ChangeStatus;

use App\Enum\TaskStatus;

final class ChangeStatusCommand
{
    public function __construct(
        public readonly int $taskId,
        public readonly TaskStatus $status,
    ) {
    }
}
