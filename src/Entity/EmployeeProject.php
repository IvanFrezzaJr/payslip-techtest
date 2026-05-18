<?php

namespace App\Entity;

use App\Enum\ProjectRole;
use Doctrine\DBAL\Types\Types;
use App\Repository\EmployeeProjectRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: EmployeeProjectRepository::class)]
#[ORM\UniqueConstraint(name: "uniq_employee_project", columns: ["employee_id", "project_id"])]
class EmployeeProject
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'projects')]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    private ?Employee $employee = null;

    #[ORM\ManyToOne(inversedBy: 'members')]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    private ?Project $project = null;

    #[ORM\Column(type: Types::STRING, length: 50)]
    private string $role;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getEmployee(): ?Employee
    {
        return $this->employee;
    }

    public function setEmployee(?Employee $employee): static
    {
        $this->employee = $employee;
        return $this;
    }

    public function getProject(): ?Project
    {
        return $this->project;
    }

    public function setProject(?Project $project): static
    {
        $this->project = $project;
        return $this;
    }

    public function getRole(): ProjectRole
    {
        return ProjectRole::from($this->role);

    }

    public function setRole(ProjectRole $role): static
    {
        $this->role = $role->value;
        return $this;
    }
}