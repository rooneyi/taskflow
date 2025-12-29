<?php

namespace App\Entity;

use App\Repository\ProjectRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ProjectRepository::class)]
class Project
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    public private(set) ?int $id = null;



    public function __construct(
        #[ORM\Column(length: 255)]
        public private(set) string $name,
        #[ORM\ManyToOne]
        #[ORM\JoinColumn(nullable: false)]
        public private(set) User $owner,
        

    ){
    }
    public function name(): string
    {
        return $this->name;
    }

    public function owner(): User
    {
        return $this->owner;
    }

    public static function create(string $name, User $owner): self
    {
        return new self($name, $owner);
    }

    public function updateProject(string $name): void
    {
        if (trim($name) === '') {
        throw new \InvalidArgumentException('Project name cannot be empty');
    }
        $this->rename($name);
    }

    public function rename(string $name): void
    {
        if (trim($name) === '') {
            throw new \InvalidArgumentException('Nom de projet invalide.');
        }

        $this->name = $name;
    }

}
