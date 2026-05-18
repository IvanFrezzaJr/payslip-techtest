<?php

use App\DTO\ProjectRequestDTO;
use App\Repository\ProjectRepository;
use App\Tests\KernelTestCaseWithSchema;

class ProjectRepositoryTest extends KernelTestCaseWithSchema
{
    public function testCreate(): void
    {
        $repo = self::getContainer()->get(ProjectRepository::class);

        $result = $repo->create(new ProjectRequestDTO('SOMETHING'));

        $this->assertSame('SOMETHING', $result->name);
    }
}