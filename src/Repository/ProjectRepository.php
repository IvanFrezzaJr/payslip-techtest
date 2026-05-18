<?php

namespace App\Repository;

use App\Entity\Project;
use App\DTO\ProjectResponseDTO;
use App\DTO\ProjectRequestDTO;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Project>
 */
class ProjectRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Project::class);
    }

        public function findAll(): array
    {
        $projects = $this->createQueryBuilder('c')
        ->orderBy('c.name', 'ASC')
        ->getQuery()
        ->getResult();

        return array_map(
            fn (Project $project) => [
                'id' => $project->getId(),
                'name' => $project->getName(),
            ],
            $projects
        );
    }

    public function create(ProjectRequestDTO $dto): ProjectResponseDTO
    {
        $entity = new Project();
        $entity->setName($dto->name);

        $em = $this->getEntityManager();
        $em->persist($entity);
        $em->flush();

        return new ProjectResponseDTO(
            id: $entity->getId(),
            name: $entity->getName()
        );
    }
}
