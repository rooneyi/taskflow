<?php

namespace App\Application\Project;

use App\Domain\ValuesObject\TaskDescription;
use App\Repository\ProjectRepository;
use Doctrine\ORM\EntityManagerInterface;

final class AddTaskProjectHandler
{
    public function __construct(
        private ProjectRepository $projectRepository,
        private EntityManagerInterface $entityManager
    ) {}

    public function handle(
        int $projectId,
        string $title,
        ?string $description
    ): void {
        $project = $this->projectRepository->find($projectId);

        if (!$project) {
            throw new \DomainException('Project not found.');
        }

        $taskDescription = $description
            ? new TaskDescription($description)
            : null;

        $project->addTask($title, $taskDescription);

        $this->entityManager->flush();
    }
}
