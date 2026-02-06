<?php

namespace App\Repository;

use App\Domain\Entity\ProjectMember;
use Doctrine\Bundle\Bundle\AbstractServiceBundle\DependencyInjection\Compiler\ContainerAliasPass;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<ProjectMember>
 */
class ProjectMemberRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, ProjectMember::class);
    }
}
