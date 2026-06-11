<?php

namespace App\Entity;

use App\Repository\UserRepository;
use DateTimeImmutable;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: UserRepository::class)]
#[ORM\Table(name: '`user`')]
class User
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $email = null;

    #[ORM\Column(length: 255)]
    private ?string $firstname = null;

    #[ORM\Column(length: 255)]
    private ?string $lastname = null;

    #[ORM\Column(length: 255)]
    private ?string $password = null;

    #[ORM\Column(type: Types::DATE_IMMUTABLE)]
    private ?\DateTime $birthdate = null;

    #[ORM\OneToOne(inversedBy: 'owner', cascade: ['persist', 'remove'])]
    private ?Todolist $todolist = null;

    public function __construct(
        ?string $email = null,
        ?string $lastname = null,
        ?string $firstname = null,
        ?string $password = null,
        ?\DateTime $birthdate = null,
        ?Todolist $todolist = null
    ) {
        $this->email = $email;
        $this->lastname = $lastname;
        $this->firstname = $firstname;
        $this->password = $password;
        $this->birthdate = $birthdate;
        $this->setTodolist($todolist);
    }

    public function isValid(): bool
    {
        if (!isset($this->email) || $this->email === '' || !filter_var($this->email, FILTER_VALIDATE_EMAIL)) {
            return false;
        }
        if (!isset($this->lastname) || $this->lastname === '' || !isset($this->firstname) || $this->firstname === '') {
            return false;
        }
        if (
            $this->password === null
            || !preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).{8,40}$/', $this->password)
        ) {
            return false;
        }
        if (!isset($this->birthdate) ||  date_diff($this->birthdate, new DateTimeImmutable)->y < 13) {
            return false;
        }
        return true;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(string $email): static
    {
        $this->email = $email;

        return $this;
    }

    public function getFirstname(): ?string
    {
        return $this->firstname;
    }

    public function setFirstname(string $firstname): static
    {
        $this->firstname = $firstname;

        return $this;
    }

    public function getLastname(): ?string
    {
        return $this->lastname;
    }

    public function setLastname(string $lastname): static
    {
        $this->lastname = $lastname;

        return $this;
    }

    public function getPassword(): ?string
    {
        return $this->password;
    }

    public function setPassword(string $password): static
    {
        $this->password = $password;

        return $this;
    }

    public function getBirthdate(): ?\DateTime
    {
        return $this->birthdate;
    }

    public function setBirthdate(\DateTime $birthdate): static
    {
        $this->birthdate = $birthdate;

        return $this;
    }

    public function getTodolist(): ?Todolist
    {
        return $this->todolist;
    }

    public function setTodolist(?Todolist $todolist): static
    {
        if ($todolist !== null && !$this->isValid()) {
            return $this;
        }

        $this->todolist = $todolist;

        return $this;
    }
}
