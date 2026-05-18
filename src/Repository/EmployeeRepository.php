<?php

namespace App\Repository;

use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

use App\DTO\EmployeeRequestDTO;
use App\Entity\Employee;
use App\Entity\Company;
use App\Entity\EmployeeProject;
use App\Entity\Project;
use App\Enum\EmployeePosition;
use App\Enum\ProjectRole;


/**
 * @extends ServiceEntityRepository<Employee>
 */
class EmployeeRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Employee::class);
    }

    public function create(EmployeeRequestDTO $dto): array
    {
        $em = $this->getEntityManager();

        $company = $em->getRepository(Company::class)
            ->find($dto->companyId);

        if (!$company) {
            throw new \InvalidArgumentException('Company not found');
        }

        $employee = new Employee();

        $employee->setCompany($company);
        $employee->setFirstName($dto->firstName);
        $employee->setLastName($dto->lastName);
        $employee->setEmail($dto->email);
        $employee->setPosition(EmployeePosition::from($dto->position));
        $employee->setSalary($dto->salary);
        $employee->setBonus($dto->bonus);
        $employee->setInsuranceAmount($dto->insuranceAmount);
        $employee->setEmploymentStartDate(
            new \DateTime($dto->employmentStartDate)
        );

        if ($dto->employmentEndDate) {
            $employee->setEmploymentEndDate(
                new \DateTime($dto->employmentEndDate)
            );
        }

        $em->persist($employee);

        foreach ($dto->projects as $projectDTO) {

            $project = $em->getRepository(Project::class)
                ->find($projectDTO->projectId);

            if (!$project) {
                throw new \InvalidArgumentException(
                    sprintf('Project %d not found', $projectDTO->projectId)
                );
            }

            $employeeProject = new EmployeeProject();

            $employeeProject->setEmployee($employee);
            $employeeProject->setProject($project);
            $employeeProject->setRole(
                ProjectRole::from($projectDTO->role)
            );

            $em->persist($employeeProject);
        }

        $em->flush();

        return $this->mapEmployeeResponse($employee);
    }


    public function findAllPaginated(int $page, int $limit): array
    {
        $qb = $this->createQueryBuilder('e')
            ->leftJoin('e.projects', 'ep')
            ->addSelect('ep')
            ->leftJoin('ep.project', 'p')
            ->addSelect('p')
            ->orderBy('e.id', 'DESC')
            ->setFirstResult(($page - 1) * $limit)
            ->setMaxResults($limit);

        $employees = $qb->getQuery()->getResult();

        $data = array_map(
            fn (Employee $employee) => $this->mapEmployeeResponse($employee),
            $employees
        );

        $total = $this->createQueryBuilder('e')
            ->select('COUNT(e.id)')
            ->getQuery()
            ->getSingleScalarResult();

        return [
            'data' => $data,
            'meta' => [
                'page' => $page,
                'limit' => $limit,
                'total' => (int) $total,
                'pages' => (int) ceil($total / $limit),
            ]
        ];
    }


    private function mapEmployeeResponse(Employee $employee): array
    {
        $projects = [];

        foreach ($employee->getProjects() as $employeeProject) {
            $projects[] = [
                'projectId' => $employeeProject->getProject()->getId(),
                'role' => $employeeProject->getRole()->value,
            ];
        }

        return [
            'id' => $employee->getId(),
            'companyId' => $employee->getCompany()->getId(),
            'firstName' => $employee->getFirstName(),
            'lastName' => $employee->getLastName(),
            'email' => $employee->getEmail(),
            'position' => $employee->getPosition()->value,
            'salary' => $employee->getSalary(),
            'bonus' => $employee->getBonus(),
            'insuranceAmount' => $employee->getInsuranceAmount(),
            'employmentStartDate' => $employee
                ->getEmploymentStartDate()
                ?->format('Y-m-d'),
            'employmentEndDate' => $employee
                ->getEmploymentEndDate()
                ?->format('Y-m-d'),
            'projects' => $projects,
        ];
    }
}
