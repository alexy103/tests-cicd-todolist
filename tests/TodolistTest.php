<?php

declare(strict_types=1);

use App\Entity\Todolist;
use App\Entity\User;
use App\Entity\Item;
use PHPUnit\Framework\TestCase;

final class TodolistTest extends TestCase
{
    private User $user;

    protected function setUp(): void
    {
        $this->user = new User('admin@gmail.com', 'Doe', 'John', 'Password1', new DateTime('-20 years'), null);
    }

    public function testOnlyValidUserCanCreateATodoList(): void
    {
        $this->user->setEmail('invalid');

        $todolist = new Todolist();

        $this->user->setTodolist($todolist);

        $this->assertFalse($this->user->isValid());
        $this->assertNull($this->user->getTodolist());
    }

    public function testSetTodolistShouldSetTodolistIfUserIsValid(): void
    {
        $todolist = new Todolist();
        $this->user->setTodolist($todolist);
        $this->assertSame($todolist, $this->user->getTodolist());
    }

    public function testShouldAddItemToTodolist(): void
    {
        $todolist = new Todolist($this->user);
        $item = new Item();
        $item->setName('Test Item');
        $item->setContent('This is a test item.');
        $item->setCreationDate(new DateTimeImmutable());

        $todolist->addItem($item);

        $this->assertCount(1, $todolist->getItems());
        $this->assertSame($item, $todolist->getItems()->first());
    }

    public function testShouldNotAddItemToTodolistIfUserIsInvalid(): void
    {
        $invalidUser = new User('', '', '', '', new DateTime('-20 years'), null);
        $todolist = new Todolist($invalidUser);
        $item = new Item();
        $item->setName('Test Item');
        $item->setContent('This is a test item.');
        $item->setCreationDate(new DateTimeImmutable());

        $todolist->addItem($item);

        $this->assertCount(0, $todolist->getItems());
    }

    public function testShouldAddItemToTodolistIfLastInsertionIsOlderThanHalfAnHour(): void
    {
        $todolist = new Todolist($this->user);
        $item1 = new Item();
        $item1->setName('Test Item 1');
        $item1->setContent('This is the first test item.');
        $item1->setCreationDate(new DateTimeImmutable('-2 hours'));

        $todolist->addItem($item1);
        $todolist->setLastInsertion(new DateTimeImmutable('-2 hours'));


        $item2 = new Item();
        $item2->setName('Test Item 2');
        $item2->setContent('This is the second test item.');
        $item2->setCreationDate(new DateTimeImmutable());

        $todolist->addItem($item2);

        $this->assertCount(2, $todolist->getItems());
    }

    public function testShouldNotAddItemToTodolistIfLastInsertionIsNewerThanHalfAnHour(): void
    {
        $todolist = new Todolist($this->user);
        $item1 = new Item();
        $item1->setName('Test Item 1');
        $item1->setContent('This is the first test item.');
        $item1->setCreationDate(new DateTimeImmutable());

        $todolist->addItem($item1);

        $item2 = new Item();
        $item2->setName('Test Item 2');
        $item2->setContent('This is the second test item.');
        $item2->setCreationDate(new DateTimeImmutable());

        $todolist->addItem($item2);

        $this->assertCount(1, $todolist->getItems());
    }

    public function testShouldNotAddMoreThan10ItemsToTodolist(): void
    {
        $todolist = new Todolist($this->user);

        for ($i = 0; $i < 12; $i++) {
            $item = new Item();
            $item->setName('Test Item ' . $i);
            $item->setContent('This is test item number ' . $i);
            $item->setCreationDate(new DateTimeImmutable('-1 hour'));

            $todolist->addItem($item);
            $todolist->setLastInsertion(new DateTimeImmutable('-31 minutes'));
        }

        $this->assertCount(10, $todolist->getItems());
    }

    public function testSaveShouldBeCalledWhenSavingItem(): void
    {
        $item = new Item();
        $item->setName('Test Item');
        $item->setContent('This is a test item.');
        $item->setCreationDate(new DateTimeImmutable());

        $todoList = $this->createMock(Todolist::class);

        $todoList
            ->expects($this->once())
            ->method('save')
            ->with($item)
            ->willThrowException(new \Exception('Not implemented yet'));

        $this->expectException(Exception::class);
        $this->expectExceptionMessageIsOrContains('Not implemented yet');

        $todoList->save($item);
    }
}
