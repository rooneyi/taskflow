<?php

declare(strict_types=1);

namespace App\Domain\ValuesObject;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Embeddable]
final class TaskDescription
{
    #[ORM\Column(type: 'text')]
    private string $description;

    public function __construct(string $description)
    {
        $description = trim($description);
        if (mb_strlen($description) > 1000) {
            throw new \DomainException('Task description too long.');
        }

        $this->description = $description;
    }

    public function value(): string
    {
        return $this->description;
    }
}
