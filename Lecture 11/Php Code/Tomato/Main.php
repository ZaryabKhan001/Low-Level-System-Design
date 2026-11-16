<?php

use Models\User;
use Strategies\UpiPaymentStrategy;

// Autoloader: turns a class name into a file path and loads it
spl_autoload_register(function ($className) {
    $parts = explode('\\', $className);

    if (count($parts) === 1) {
        // No namespace (e.g. "TomatoApp") -> file sits right next to Main.php
        $path = __DIR__ . '/' . $className . '.php';
    } else {
        // "Models\User" -> models/User.php
        $folder = strtolower($parts[0]);
        $file = $parts[1];
        $path = __DIR__ . '/' . $folder . '/' . $file . '.php';
    }

    require_once $path;
});

// ---------------- Simulating a happy flow ----------------

// Create the app (this also loads the 3 restaurants)
$tomato = new TomatoApp();

// A user arrives
$user = new User(101, "Aditya", "Delhi");
echo "User: " . $user->getName() . " is active.\n";

// User searches for restaurants by location
$restaurantList = $tomato->searchRestaurants("Delhi");

if (empty($restaurantList)) {
    echo "No restaurants found!\n";
    return;
}

echo "Found Restaurants:\n";
foreach ($restaurantList as $restaurant) {
    echo " - " . $restaurant->getName() . "\n";
}

// User selects the first restaurant
$tomato->selectRestaurant($user, $restaurantList[0]);
echo "Selected restaurant: " . $restaurantList[0]->getName() . "\n";

// User adds items to the cart
$tomato->addToCart($user, "P1");
$tomato->addToCart($user, "P2");

$tomato->printUserCart($user);

// User checks out: deliver now, pay by UPI
$order = $tomato->checkoutNow($user, "Delivery", new UpiPaymentStrategy("1234567890"));

// User pays. If payment succeeds, a notification is sent and the cart is cleared.
$tomato->payForOrder($user, $order);
