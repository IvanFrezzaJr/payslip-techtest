<?php

namespace App\DTO;

class CompanyResponseDTO
{
    public function __construct(
        public readonly int $id,
        public readonly string $name,
    ) {}
}