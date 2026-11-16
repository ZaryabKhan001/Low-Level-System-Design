<?php

namespace Managers;

use Models\Restaurant;

class RestaurantManager
{
    private static ?RestaurantManager $instance = null;

    private array $restaurants = [];
    private function __construct() {}

    public static function getInstance(): RestaurantManager
    {
        if (self::$instance === null) {
            self::$instance = new RestaurantManager();
        }
        return self::$instance;
    }

    public function addRestaurant(Restaurant $r): void
    {
        $this->restaurants[] = $r;
    }

    /** @return Restaurant[] */
    public function searchByLocation(string $loc): array
    {
        $result = [];
        $loc = strtolower($loc);

        foreach ($this->restaurants as $r) {
            // Compare in lowercase so "delhi" matches "Delhi"
            if (strtolower($r->getLocation()) === $loc) {
                $result[] = $r;
            }
        }
        return $result;
    }
}
