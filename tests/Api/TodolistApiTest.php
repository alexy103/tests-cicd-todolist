<?php

declare(strict_types=1);

namespace App\Tests\Api;

use ApiPlatform\Symfony\Bundle\Test\ApiTestCase;

final class TodoListApiTest extends ApiTestCase
{
    public function testGetTodoListsShouldReturnSuccess(): void
    {
        static::createClient()->request('GET', '/api/todo_lists');

        $this->assertResponseIsSuccessful();
        $this->assertResponseHeaderSame('content-type', 'application/ld+json; charset=utf-8');
    }

    public function testGetTodoListsShouldReturnJsonLdCollection(): void
    {
        static::createClient()->request('GET', '/api/todo_lists');

        $this->assertResponseIsSuccessful();

        $this->assertJsonContains([
            '@context' => '/api/contexts/Todolist',
            '@type' => 'Collection',
        ]);
    }
}
