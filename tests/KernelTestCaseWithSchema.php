<?php

namespace App\Tests;

use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Tools\SchemaTool;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;

abstract class KernelTestCaseWithSchema extends KernelTestCase
{
    protected static EntityManagerInterface $em;

    protected function setUp(): void
    {
        self::bootKernel();

        self::$em = self::getContainer()->get('doctrine')->getManager();

        $schemaTool = new SchemaTool(self::$em);

        $metadata = self::$em->getMetadataFactory()->getAllMetadata();

        $schemaTool->dropSchema($metadata);
        $schemaTool->createSchema($metadata);
    }
}