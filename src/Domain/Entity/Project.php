<?php

namespace App\Domain\Entity;

use App\Domain\ValuesObject\ProjectName;
use App\Domain\ValuesObject\TaskDescription;
use App\Domain\Enum\TaskStatus;
use App\Repository\ProjectRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use App\Enum\ProjectRole;

#[ORM\Entity(repositoryClass: ProjectRepository::class)]
final class Project
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    public private(set) ?int $id = null;

    /** @var Collection<int, Task> */
    #[ORM\OneToMany(mappedBy: 'project', targetEntity: Task::class, cascade: ['persist'], orphanRemoval: true)]
    private Collection $tasks;

    /** @var Collection<int, ProjectMember> */
    #[ORM\OneToMany(mappedBy: 'project', targetEntity: ProjectMember::class, cascade: ['persist', 'remove'], orphanRemoval: true)]
    private Collection $projectMembers;

    public function __construct(
        #[ORM\Embedded(class: ProjectName::class, columnPrefix: false)]
        public private(set) ProjectName $name,

        #[ORM\ManyToOne]
        #[ORM\JoinColumn(nullable: false)]
        public private(set) User $owner,
    ) {
        $this->tasks = new ArrayCollection();
        $this->projectMembers = new ArrayCollection();
        $this->addMember($owner, ProjectRole::OWNER);
    }

    /* ================= Domain behavior ================= */

    public static function create(ProjectName $name, User $owner): self
    {
        return new self($name, $owner);
    }

    public function addMember(User $user, ProjectRole $role = ProjectRole::MEMBER): ProjectMember
    {
        foreach ($this->projectMembers as $projectMember) {
            if ($projectMember->getUser() === $user) {
                return $projectMember;
            }
        }

        $projectMember = new ProjectMember($this, $user, $role);
        $this->projectMembers->add($projectMember);

        return $projectMember;
    }

    public function removeMember(User $user): void
    {
        foreach ($this->projectMembers as $key => $projectMember) {
            if ($projectMember->getUser() === $user) {
                $this->projectMembers->remove($key);
                break;
            }
        }
    }

    /** @return Collection<int, ProjectMember> */
    public function getProjectMembers(): Collection
    {
        return $this->projectMembers;
    }

    /** @return Collection<int, User> */
    public function members(): Collection
    {
        return $this->projectMembers->map(fn(ProjectMember $pm) => $pm->getUser());
    }

    public function rename(ProjectName $name): void
    {
        $this->name = $name;
    }

    public function addTask(string $title, ?TaskDescription $description): Task
    {
        $task = new Task(
            $title,
            $description,
            TaskStatus::TODO,
            $this
        );

        $this->tasks->add($task);

        return $task;
    }

    /** @return Collection<int, Task> */
    public function tasks(): Collection
    {
        return $this->tasks;
    }
}
