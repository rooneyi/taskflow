<?php

namespace App\Application\Task\CreateTask;

use App\Domain\Entity\Project;
use App\Domain\ValuesObject\TaskDescription;
use App\Repository\ProjectRepository;
use Doctrine\ORM\EntityManagerInterface;

final class CreateTaskHandler
{
    public function __construct(
        private ProjectRepository $projectRepository,
        private EntityManagerInterface $em,
    ) {
    }

    public function __invoke(CreateTaskCommand $command): void
    {
        $project = $this->projectRepository->find($command->projectId);

        if (!$project instanceof Project) {
            throw new \DomainException('Project not found.');
        }

        $description = $command->description
            ? new TaskDescription($command->description)
            : null;

        $project->addTask(
            $command->title,
            $description
        );

        $this->em->flush();
    }
}
