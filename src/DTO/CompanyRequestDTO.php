<?php

namespace App\DTO;

use Symfony\Component\Validator\Constraints as Assert;

class CompanyRequestDTO
{
    public function __construct(
        #[Assert\NotBlank]
        #[Assert\Length(max: 255)]
        public ?string $name = null,
    ) {}
}
