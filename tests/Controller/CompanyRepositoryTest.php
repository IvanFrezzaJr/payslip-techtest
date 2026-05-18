<?php

use App\DTO\CompanyRequestDTO;
use App\Repository\CompanyRepository;
use App\Tests\KernelTestCaseWithSchema;

class CompanyRepositoryTest extends KernelTestCaseWithSchema
{
    public function testCreate(): void
    {
        $repo = self::getContainer()->get(CompanyRepository::class);

        $result = $repo->create(new CompanyRequestDTO('ACME'));

        $this->assertSame('ACME', $result->name);
    }
}