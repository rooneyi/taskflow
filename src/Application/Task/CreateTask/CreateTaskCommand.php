<?php

namespace App\Application\Task\CreateTask;

final class CreateTaskCommand
{
    public function __construct(
        public readonly int $projectId,
        public readonly string $title,
        public readonly ?string $description,
    ) {
    }
}
