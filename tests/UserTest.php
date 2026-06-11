<?php

declare(strict_types=1);

use App\Entity\Todolist;
use App\Entity\User;
use App\Entity\Item;
use PHPUnit\Framework\TestCase;

final class UserTest extends TestCase
{
    private User $user;

    protected function setUp(): void
    {
        $this->user = new User('admin@gmail.com', 'Doe', 'John', 'Password1', new DateTime('-20 years'), null);
    }

    public function testIsValidShouldReturnTrue(): void
    {
        $result = $this->user->isValid();
        $this->assertTrue($result);
    }

    public function testIsValidShouldReturnFalseIfEmailIsEmpty(): void
    {
        $this->user->setEmail('');
        $result = $this->user->isValid();
        $this->assertFalse($result);
    }

    public function testIsValidShouldReturnFalseIfEmailIsInvalid(): void
    {
        $this->user->setEmail('invalid');
        $result = $this->user->isValid();
        $this->assertFalse($result);
    }

    public function testIsValidShouldReturnFalseIfLastNameIsEmpty(): void
    {
        $this->user->setLastname('');
        $result = $this->user->isValid();
        $this->assertFalse($result);
    }

    public function testIsValidShouldReturnFalseIfFirstnameIsEmpty(): void
    {
        $this->user->setFirstname('');
        $result = $this->user->isValid();
        $this->assertFalse($result);
    }

    public function testIsValidShouldReturnFalseIfUserIsUnder13(): void
    {
        $this->user->setBirthdate(new DateTime('-12 years'));
        $result = $this->user->isValid();
        $this->assertFalse($result);
    }

    public function testIsValidShouldReturnTrueIfUserIsExactly13(): void
    {
        $this->user->setBirthdate(new DateTime('-13 years'));
        $result = $this->user->isValid();
        $this->assertTrue($result);
    }

    public function testIsValidShouldReturnTrueIfUserIsOver13(): void
    {
        $result = $this->user->isValid();
        $this->assertTrue($result);
    }
}
