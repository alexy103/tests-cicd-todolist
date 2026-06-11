<?php

namespace App\Service;

use App\Entity\Item;
use App\Entity\Todolist;

class TodoListService
{
    public function __construct(
        private EmailSenderService $emailSenderService
    ) {}

    public function add(Todolist $todoList, Item $item): void
    {
        $beforeCount = $todoList->getItems()->count();

        $todoList->addItem($item);

        $afterCount = $todoList->getItems()->count();

        if ($beforeCount < 8 && $afterCount === 8 && $todoList->getOwner() !== null) {
            $this->emailSenderService->sendTodoListAlmostFullEmail($todoList->getOwner());
        }
    }
}
