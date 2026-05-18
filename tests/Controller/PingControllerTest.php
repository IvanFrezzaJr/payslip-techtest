<?php

namespace App\Tests\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

class PingControllerTest extends WebTestCase
{
    public function testPingEndpointReturnsPong(): void
    {
        $client = static::createClient();

        $client->request('GET', '/ping');

        // status HTTP 200
        $this->assertResponseIsSuccessful();

        // valida JSON exatamente esperado
        $this->assertJsonStringEqualsJsonString(
            json_encode(['message' => 'pong']),
            $client->getResponse()->getContent()
        );
    }

    public function testPingResponseIsJson(): void
    {
        $client = static::createClient();

        $client->request('GET', '/ping');

        $this->assertResponseHeaderSame('Content-Type', 'application/json');
    }
}