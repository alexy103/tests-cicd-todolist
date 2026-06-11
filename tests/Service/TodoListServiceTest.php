<?php

declare(strict_types=1);

use App\Entity\Item;
use App\Entity\Todolist;
use App\Entity\User;
use App\Service\EmailSenderService;
use App\Service\TodoListService;
use PHPUnit\Framework\TestCase;

final class TodoListServiceTest extends TestCase
{
    private User $user;

    protected function setUp(): void
    {
        $this->user = new User(
            'admin@gmail.com',
            'Doe',
            'John',
            'Password1',
            new DateTime('-20 years'),
            null
        );
    }

    public function testShouldSendEmailWhenAddingEighthItem(): void
    {
        $emailSenderService = $this->createMock(EmailSenderService::class);

        $emailSenderService
            ->expects($this->once())
            ->method('sendTodoListAlmostFullEmail')
            ->with($this->user);

        $todoListService = new TodoListService($emailSenderService);

        $todoList = new Todolist($this->user);

        for ($i = 1; $i <= 7; $i++) {
            $item = new Item();
            $item->setName('Test Item ' . $i);
            $item->setContent('This is test item number ' . $i);
            $item->setCreationDate(new DateTimeImmutable());

            $todoList->addItem($item);
            $todoList->setLastInsertion(new DateTimeImmutable('-31 minutes'));
        }

        $item = new Item();
        $item->setName('Test Item 8');
        $item->setContent('This is test item number 8');
        $item->setCreationDate(new DateTimeImmutable());

        $todoListService->add($todoList, $item);

//        $this->assertCount(8, $todoList->getItems());
    }

    public function testShouldNotSendEmailBeforeEighthItem(): void
    {
        $emailSenderService = $this->createMock(EmailSenderService::class);

        $emailSenderService
            ->expects($this->never())
            ->method('sendTodoListAlmostFullEmail');

        $todoListService = new TodoListService($emailSenderService);

        $todoList = new Todolist($this->user);

        for ($i = 1; $i <= 6; $i++) {
            $item = new Item();
            $item->setName('Test Item ' . $i);
            $item->setContent('This is test item number ' . $i);
            $item->setCreationDate(new DateTimeImmutable());

            $todoList->addItem($item);
            $todoList->setLastInsertion(new DateTimeImmutable('-31 minutes'));
        }

        $item = new Item();
        $item->setName('Test Item 7');
        $item->setContent('This is test item number 7');
        $item->setCreationDate(new DateTimeImmutable());

        $todoListService->add($todoList, $item);

        $this->assertCount(7, $todoList->getItems());
    }
}
