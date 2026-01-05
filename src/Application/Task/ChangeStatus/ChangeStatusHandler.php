<?php

namespace App\Application\Task\ChangeTaskStatus;

use App\Entity\Task;
use App\Enum\TaskStatus;
use App\Repository\TaskRepository;
use Doctrine\ORM\EntityManagerInterface;

final class ChangeTaskStatusHandler
{
    public function __construct(
        private TaskRepository $taskRepository,
        private EntityManagerInterface $em,
    ) {
    }

    public function __invoke(ChangeTaskStatusCommand $command): void
    {
        $task = $this->taskRepository->find($command->taskId);

        if (!$task instanceof Task) {
            throw new \DomainException('Task not found.');
        }

        match ($command->status) {
            TaskStatus::TODO => null,
            TaskStatus::IN_PROGRESS => $task->start(),
            TaskStatus::COMPLETED => $task->complete(),
        };

        $this->em->flush();
    }
}
