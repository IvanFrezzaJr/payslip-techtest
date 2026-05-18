<?php

namespace App\DTO;

class ProjectResponseDTO
{
    public function __construct(
        public readonly int $id,
        public readonly string $name,
    ) {}
}