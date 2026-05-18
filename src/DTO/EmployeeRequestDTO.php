<?php

namespace App\DTO;

use Symfony\Component\Validator\Constraints as Assert;

class EmployeeRequestDTO
{
    public function __construct(
        #[Assert\NotNull]
        #[Assert\Positive]
        public ?int $companyId = null,

        #[Assert\NotBlank]
        #[Assert\Length(max: 255)]
        public ?string $firstName = null,

        #[Assert\NotBlank]
        #[Assert\Length(max: 255)]
        public ?string $lastName = null,

        #[Assert\NotBlank]
        #[Assert\Email]
        public ?string $email = null,

        #[Assert\NotBlank]
        public ?string $position = null,

        public ?float $salary = null,

        public ?float $bonus = null,

        public ?float $insuranceAmount = null,

        #[Assert\NotBlank]
        public ?string $employmentStartDate = null,

        public ?string $employmentEndDate = null,

        public array $projects = [],
    ) {}
}