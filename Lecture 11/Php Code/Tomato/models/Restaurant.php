<?php

namespace Models;

class Restaurant
{
    private static int $nextRestaurantId = 0;

    private int $restaurantId;
    private string $name;
    private string $location;
    private array $menu = [];

    public function __construct(string $name, string $location)
    {
        $this->name = $name;
        $this->location = $location;
        $this->restaurantId = ++self::$nextRestaurantId;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function setName(string $name): void
    {
        $this->name = $name;
    }

    public function getLocation(): string
    {
        return $this->location;
    }

    public function setLocation(string $location): void
    {
        $this->location = $location;
    }

    public function addMenuItem(MenuItem $item): void
    {
        $this->menu[] = $item;
    }

    public function getMenu(): array
    {
        return $this->menu;
    }

    public function getRestaurantId(): int
    {
        return $this->restaurantId;
    }
}
