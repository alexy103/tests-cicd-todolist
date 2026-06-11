<?php

declare(strict_types=1);

namespace App\Tests\Api;

use ApiPlatform\Symfony\Bundle\Test\ApiTestCase;

final class TodolistApiTest extends ApiTestCase
{
    protected static ?bool $alwaysBootKernel = true;

    public function testGetTodoListsShouldReturnSuccess(): void
    {
        self::createClient()->request('GET', '/api/todolists');

        $this->assertResponseIsSuccessful();
        $this->assertResponseHeaderSame('content-type', 'application/ld+json; charset=utf-8');
    }

    public function testGetTodoListsShouldReturnJsonLdCollection(): void
    {
        self::createClient()->request('GET', '/api/todolists');

        $this->assertResponseIsSuccessful();

        $this->assertJsonContains([
            '@context' => '/api/contexts/Todolist',
            '@type' => 'Collection',
        ]);
    }
}
