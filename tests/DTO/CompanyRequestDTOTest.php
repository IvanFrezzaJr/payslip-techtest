<?php

namespace App\Tests\Unit\DTO;

use App\DTO\CompanyRequestDTO;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\Component\Validator\Validator\ValidatorInterface;

class CompanyRequestDTOTest extends KernelTestCase
{
    public function testNameCannotBeBlank(): void
    {
        self::bootKernel();

        /** @var ValidatorInterface $validator */
        $validator = self::getContainer()->get(ValidatorInterface::class);

        $dto = new CompanyRequestDTO(name: null);

        $errors = $validator->validate($dto);

        $this->assertGreaterThan(0, count($errors));
    }

    public function testValidNamePasses(): void
    {
        self::bootKernel();

        /** @var ValidatorInterface $validator */
        $validator = self::getContainer()->get(ValidatorInterface::class);

        $dto = new CompanyRequestDTO(name: 'ACME');

        $errors = $validator->validate($dto);

        $this->assertCount(0, $errors);
    }
}