<?php

namespace App\Domain\Entity;

use App\Domain\ValuesObject\TaskDescription;
use App\Domain\Enum\TaskStatus;
use App\Repository\TaskRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: TaskRepository::class)]
class Task
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    public private(set) ?int $id = null;

    public function __construct(
        #[ORM\Column(length: 255)]
        public private(set) string $title,

        #[ORM\Embedded(class: TaskDescription::class, columnPrefix: false)]
        public private(set) ?TaskDescription $description,

        #[ORM\Column(enumType: TaskStatus::class)]
        public private(set) TaskStatus $status,

        #[ORM\ManyToOne(inversedBy: 'tasks')]
        #[ORM\JoinColumn(nullable: false)]
        private Project $project,
        
        #[ORM\ManyToOne]
        public private(set) ?User $assignedTo = null,
    ) {
    }

    /* ================= Domain behavior ================= */

    public function start(): void
    {
        $this->status = TaskStatus::IN_PROGRESS;
    }

    public function complete(): void
    {
        $this->status = TaskStatus::COMPLETED;
    }

    public function rename(string $title): void
    {
        $this->title = trim($title);
    }

    public function changeDescription(?TaskDescription $description): void
    {
        $this->description = $description;
    }

    public function changeStatus(TaskStatus $status): void
    {
        if ($this->status === TaskStatus::COMPLETED && $status !== TaskStatus::COMPLETED) {
            // Allow reopening if necessary, or keep strict rule. 
            // Previous code: throw new \DomainException('Completed task cannot be changed.');
            // Let's keep existing logic but allow assignment change regardless of status?
        }
        
        // Wait, I shouldn't change changeStatus logic here unless requested.
        // Keeping original logic, just inserting assignTo.
        if ($this->status === TaskStatus::COMPLETED) {
             throw new \DomainException('Completed task cannot be changed.');
        }

        $this->status = $status;
    }

    public function assignTo(?User $user): void
    {
        $this->assignedTo = $user;
    }

    public function project(): Project
    {
        return $this->project;
    }
}