<?php

namespace App\Repository;

use App\Entity\Company;
use App\DTO\CompanyResponseDTO;
use App\DTO\CompanyRequestDTO;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Company>
 */
class CompanyRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Company::class);
    }

    public function findAll(): array
    {
        $companies = $this->createQueryBuilder('c')
        ->orderBy('c.name', 'ASC')
        ->getQuery()
        ->getResult();

        return array_map(
            fn (Company $company) => [
                'id' => $company->getId(),
                'name' => $company->getName(),
            ],
            $companies
        );
    }

    public function create(CompanyRequestDTO $dto): CompanyResponseDTO
    {
        $entity = new Company();
        $entity->setName($dto->name);

        $em = $this->getEntityManager();
        $em->persist($entity);
        $em->flush();

        return new CompanyResponseDTO(
            id: $entity->getId(),
            name: $entity->getName()
        );
    }

}
