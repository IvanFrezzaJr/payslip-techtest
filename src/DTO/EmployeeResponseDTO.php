<?php

namespace App\DTO;

class EmployeeResponseDTO
{
    public function __construct(
        public readonly int $id,
        public readonly int $companyId,
        public readonly string $firstName,
        public readonly string $lastName,
        public readonly string $email,
        public readonly string $position,
        public readonly ?float $salary,
        public readonly ?float $bonus,
        public readonly ?float $insuranceAmount,
        public readonly string $employmentStartDate,
        public readonly ?string $employmentEndDate,
        public readonly array $projects,
    ) {}
}