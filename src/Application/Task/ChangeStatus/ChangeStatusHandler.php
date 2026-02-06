<?php

namespace App\Application\Task\ChangeStatus;

use App\Domain\Entity\Task;
use App\Repository\TaskRepository;
use Doctrine\ORM\EntityManagerInterface;

final class ChangeStatusHandler
{
    public function __construct(
        private TaskRepository $taskRepository,
        private EntityManagerInterface $em,
    ) {
    }

    public function __invoke(ChangeStatusCommand $command): void
    {
        $task = $this->taskRepository->find($command->taskId);

        if (!$task instanceof Task) {
            throw new \DomainException('Task not found.');
        }

        $task->changeStatus($command->status);

        $this->em->flush();
    }
}
