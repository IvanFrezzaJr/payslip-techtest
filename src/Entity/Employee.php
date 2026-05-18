<?php

namespace App\Entity;

use App\Enum\EmployeePosition;
use App\Repository\EmployeeRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints\Email;
use Doctrine\Common\Collections\Collection;
use Doctrine\Common\Collections\ArrayCollection;


#[ORM\Entity(repositoryClass: EmployeeRepository::class)]
class Employee
{

    public function __construct()
    {
        $this->projects = new ArrayCollection();
    }

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'employees')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Company $company = null;

    #[ORM\OneToMany(
        targetEntity: EmployeeProject::class,
        mappedBy: 'employee',
        orphanRemoval: true
    )]
    private Collection $projects;

    #[ORM\Column(type: Types::STRING, length: 50)]
    private string $position;

    #[ORM\Column(length: 255)]
    private ?string $firstName = null;

    #[ORM\Column(length: 255)]
    private ?string $lastName = null;

    #[ORM\Column(length: 255, unique:True)]
    #[Email(
        mode: Email::VALIDATION_MODE_STRICT
    )]
    private ?string $email = null;

    #[ORM\Column(nullable: true)]
    private ?float $salary = null;

    #[ORM\Column(nullable: true)]
    private ?float $bonus = null;

    #[ORM\Column(nullable: true)]
    private ?float $insuranceAmount = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    private ?\DateTime $employmentStartDate = null;

    #[ORM\Column(type: Types::DATE_MUTABLE, nullable: true)]
    private ?\DateTime $employmentEndDate = null;

    public function getId(): ?int
    {
        return $this->id;
    }

        public function getCompany(): ?Company
    {
        return $this->company;
    }

    public function setCompany(?Company $company): static
    {
        $this->company = $company;
        return $this;
    }

    public function getProjects(): Collection
    {
        return $this->projects;
    }

    public function getPosition(): EmployeePosition
    {
        return EmployeePosition::from($this->position);
    }

    public function setPosition(EmployeePosition $position): static
    {
        $this->position = $position->value;
        return $this;
    }


    public function getFirstName(): ?string
    {
        return $this->firstName;
    }

    public function setFirstName(string $firstName): static
    {
        $this->firstName = $firstName;

        return $this;
    }

    public function getLastName(): ?string
    {
        return $this->lastName;
    }

    public function setLastName(string $lastName): static
    {
        $this->lastName = $lastName;

        return $this;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(string $email): static
    {
        $this->email = $email;

        return $this;
    }

    public function getSalary(): ?float
    {
        return $this->salary;
    }

    public function setSalary(?float $salary): static
    {
        $this->salary = $salary;

        return $this;
    }

    public function getBonus(): ?float
    {
        return $this->bonus;
    }

    public function setBonus(?float $bonus): static
    {
        $this->bonus = $bonus;

        return $this;
    }

    public function getInsuranceAmount(): ?float
    {
        return $this->insuranceAmount;
    }

    public function setInsuranceAmount(?float $insuranceAmount): static
    {
        $this->insuranceAmount = $insuranceAmount;

        return $this;
    }

    public function getEmploymentStartDate(): ?\DateTime
    {
        return $this->employmentStartDate;
    }

    public function setEmploymentStartDate(\DateTime $employmentStartDate): static
    {
        $this->employmentStartDate = $employmentStartDate;

        return $this;
    }

    public function getEmploymentEndDate(): ?\DateTime
    {
        return $this->employmentEndDate;
    }

    public function setEmploymentEndDate(?\DateTime $employmentEndDate): static
    {
        $this->employmentEndDate = $employmentEndDate;

        return $this;
    }
}
