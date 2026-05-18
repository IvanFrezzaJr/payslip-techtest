<?php

namespace App\DTO;

class EmployeeProjectResponseDTO
{
    public function __construct(
        public readonly int $projectId,
        public readonly string $projectName,
        public readonly string $role,
    ) {
    }
}
