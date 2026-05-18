<?php

namespace App\DTO;

use Symfony\Component\Validator\Constraints as Assert;

class ProjectRequestDTO
{
    public function __construct(
        #[Assert\NotBlank]
        #[Assert\Length(max: 255)]
        public ?string $name = null,
    ) {}
}
