<?php

namespace Models;

class PickupOrder extends Order
{
    private string $restaurantAddress;

    public function __construct()
    {
        parent::__construct();
        $this->restaurantAddress = '';
    }

    public function getType(): string
    {
        return "Pickup";
    }

    public function setRestaurantAddress(string $addr): void
    {
        $this->restaurantAddress = $addr;
    }

    public function getRestaurantAddress(): string
    {
        return $this->restaurantAddress;
    }
}
