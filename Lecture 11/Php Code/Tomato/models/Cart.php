<?php

namespace Models;

class Cart
{
    private ?Restaurant $restaurant = null;

    /** @var MenuItem[] */
    private array $items = [];

    public function addItem(MenuItem $item): void
    {
        if ($this->restaurant === null) {
            echo "Cart: Set a restaurant before adding items.\n";
            return;
        }
        $this->items[] = $item;
    }

    public function getTotalCost(): float
    {
        $sum = 0.0;

        foreach ($this->items  as $item) {
            $sum += $item->getPrice();
        }

        return $sum;
    }

    public function isEmpty(): bool
    {
        return $this->restaurant === null || empty($this->items);
    }

    public function clear(): void
    {
        $this->restaurant = null;
        $this->items = [];
    }

    public function setRestaurant(Restaurant $r): void
    {
        $this->restaurant = $r;
    }

    public function getRestaurant(): ?Restaurant
    {
        return $this->restaurant;
    }

    public function getItems(): array
    {
        return $this->items;
    }
}
