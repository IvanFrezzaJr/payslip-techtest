<?php

namespace App\DTO;

use Symfony\Component\Validator\Constraints as Assert;

class EmployeeProjectRequestDTO
{
    public function __construct(
        #[Assert\NotNull]
        #[Assert\Positive]
        public ?int $projectId = null,

        #[Assert\NotBlank]
        public ?string $role = null,
    ) {}
}