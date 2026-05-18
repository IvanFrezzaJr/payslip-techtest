<?php

namespace App\Repository;

use App\Entity\EmployeeProject;
use App\DTO\EmployeeProjectResponseDTO;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<EmployeeProject>
 */
class EmployeeProjectRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, EmployeeProject::class);
    }

    public function findProjectsByEmployee(int $employeeId): array
    {
        $relations = $this->createQueryBuilder('ep')
            ->join('ep.project', 'p')
            ->addSelect('p')
            ->where('ep.employee = :id')
            ->setParameter('id', $employeeId)
            ->getQuery()
            ->getResult();

        $result = [];

        foreach ($relations as $relation) {
            $project = $relation->getProject();

            $result[] = new EmployeeProjectResponseDTO(
                $project->getId(),
                $project->getName(),
                $relation->getRole()->value
            );
        }

        return $result;
    }

}
