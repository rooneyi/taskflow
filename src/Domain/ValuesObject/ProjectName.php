<?php

declare(strict_types=1);

namespace App\Entity\ValuesObject;

use App\Exception\InvalidProjectName;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Embeddable]
final class ProjectName
{
    #[ORM\Column(length: 255)]
    private string $name;

    public function __construct(string $name)
    {
        $name = trim($name);

        if ($name === '') {
            throw new InvalidProjectName('Project name cannot be empty.');
        }

        if (mb_strlen($name) > 255) {
            throw new InvalidProjectName('Project name cannot exceed 255 characters.');
        }

        $this->name = $name;
    }

    public function value(): string
    {
        return $this->name;
    }

    public function __toString(): string
    {
        return $this->name;
    }
}
