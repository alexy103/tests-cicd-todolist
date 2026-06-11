<?php

namespace App\Entity;

use ApiPlatform\Metadata\ApiResource;
use App\Repository\TodoListRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use DateTimeImmutable;

#[ApiResource]
#[ORM\Entity(repositoryClass: TodoListRepository::class)]
class Todolist
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\OneToOne(mappedBy: 'todolist', cascade: ['persist', 'remove'])]
    private ?User $owner = null;

    /**
     * @var Collection<int, Item>
     */
    #[ORM\OneToMany(targetEntity: Item::class, mappedBy: 'todoList')]
    private Collection $items;

    #[ORM\Column(type: Types::DATE_IMMUTABLE, nullable: true)]
    private ?DateTimeImmutable $last_insertion = null;

    public function __construct(?User $owner = null)
    {
        $this->items = new ArrayCollection();
        $this->setOwner($owner);
    }

    public function canInsert(): bool
    {
        if ($this->owner === null || !$this->owner->isValid()) {
            return false;
        }

        if ($this->last_insertion === null) {
            return true;
        }

        $now = new DateTimeImmutable();
        $diff = $now->getTimestamp() - $this->last_insertion->getTimestamp();

        return $diff >= 1800;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getOwner(): ?User
    {
        return $this->owner;
    }

    public function setOwner(?User $owner): static
    {
        // unset the owning side of the relation if necessary
        if ($owner === null && $this->owner !== null) {
            $this->owner->setTodolist(null);
        }

        // set the owning side of the relation if necessary
        if ($owner !== null && $owner->getTodolist() !== $this) {
            $owner->setTodolist($this);
        }

        $this->owner = $owner;

        return $this;
    }

    /**
     * @return Collection<int, Item>
     */
    public function getItems(): Collection
    {
        return $this->items;
    }

    public function addItem(Item $item): static
    {
        if (!$this->items->contains($item) && $this->items->count() < 10 && $this->canInsert()) {
            $this->items->add($item);
            $item->setTodoList($this);
            $this->last_insertion = new DateTimeImmutable();
        }

        return $this;
    }

    public function save(Item $item): static
    {
        throw new \Error('Not implemented yet');
    }

    public function removeItem(Item $item): static
    {
        if ($this->items->removeElement($item)) {
            if ($item->getTodoList() === $this) {
                $item->setTodoList(null);
            }
        }

        return $this;
    }

    public function getLastInsertion(): ?DateTimeImmutable
    {
        return $this->last_insertion;
    }

    public function setLastInsertion(?DateTimeImmutable $last_insertion): static
    {
        $this->last_insertion = $last_insertion;

        return $this;
    }
}
