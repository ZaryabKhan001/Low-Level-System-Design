<?php

// No namespace: like TomatoApp.java, this lives at the top level next to Main.php

use Models\{User, Cart, Restaurant, MenuItem, Order};
use Managers\{RestaurantManager, OrderManager};
use Strategies\PaymentStrategy;
use Factories\{OrderFactory, NowOrderFactory, ScheduledOrderFactory};
use Services\NotificationService;

// FACADE: one simple front door. Main.php only talks to this class and never
// touches managers, factories or services directly.
class TomatoApp
{
    public function __construct()
    {
        $this->initializeRestaurants();
    }

    // Fake starting data (a real app would load this from a database)
    public function initializeRestaurants(): void
    {
        $restaurant1 = new Restaurant("Bikaner", "Delhi");
        $restaurant1->addMenuItem(new MenuItem("P1", "Chole Bhature", 120));
        $restaurant1->addMenuItem(new MenuItem("P2", "Samosa", 15));

        $restaurant2 = new Restaurant("Haldiram", "Kolkata");
        $restaurant2->addMenuItem(new MenuItem("P1", "Raj Kachori", 80));
        $restaurant2->addMenuItem(new MenuItem("P2", "Pav Bhaji", 100));
        $restaurant2->addMenuItem(new MenuItem("P3", "Dhokla", 50));

        $restaurant3 = new Restaurant("Saravana Bhavan", "Chennai");
        $restaurant3->addMenuItem(new MenuItem("P1", "Masala Dosa", 90));
        $restaurant3->addMenuItem(new MenuItem("P2", "Idli Vada", 60));
        $restaurant3->addMenuItem(new MenuItem("P3", "Filter Coffee", 30));

        $restaurantManager = RestaurantManager::getInstance();
        $restaurantManager->addRestaurant($restaurant1);
        $restaurantManager->addRestaurant($restaurant2);
        $restaurantManager->addRestaurant($restaurant3);
    }

    /** @return Restaurant[] */
    public function searchRestaurants(string $location): array
    {
        return RestaurantManager::getInstance()->searchByLocation($location);
    }

    public function selectRestaurant(User $user, Restaurant $restaurant): void
    {
        $user->getCart()->setRestaurant($restaurant);
    }

    // The user types a code like "P1"; we find that dish on the selected restaurant's menu
    public function addToCart(User $user, string $itemCode): void
    {
        $restaurant = $user->getCart()->getRestaurant();
        if ($restaurant === null) {
            echo "Please select a restaurant first.\n";
            return;
        }

        foreach ($restaurant->getMenu() as $item) {
            if ($item->getCode() === $itemCode) {
                $user->getCart()->addItem($item);
                break;
            }
        }
    }

    // Two easy-to-use shortcuts. Each one just picks a factory...
    public function checkoutNow(User $user, string $orderType, PaymentStrategy $paymentStrategy): ?Order
    {
        return $this->checkout($user, $orderType, $paymentStrategy, new NowOrderFactory());
    }

    public function checkoutScheduled(User $user, string $orderType, PaymentStrategy $paymentStrategy, string $scheduleTime): ?Order
    {
        return $this->checkout($user, $orderType, $paymentStrategy, new ScheduledOrderFactory($scheduleTime));
    }

    // ...and hands it to ONE shared checkout. It only knows "some OrderFactory",
    // so it works for Now, Scheduled, or any factory added later.
    public function checkout(User $user, string $orderType, PaymentStrategy $paymentStrategy, OrderFactory $orderFactory): ?Order
    {
        $cart = $user->getCart();
        if ($cart->isEmpty()) {
            return null;
        }

        $order = $orderFactory->createOrder(
            $user,
            $cart,
            $cart->getRestaurant(),
            $cart->getItems(),
            $paymentStrategy,
            $cart->getTotalCost(),
            $orderType
        );

        OrderManager::getInstance()->addOrder($order);
        return $order;
    }

    public function payForOrder(User $user, Order $order): void
    {
        $isPaymentSuccess = $order->processPayment();   // Strategy pattern does the actual paying

        if ($isPaymentSuccess) {
            NotificationService::notify($order);
            $user->getCart()->clear();
        }
    }

    public function printUserCart(User $user): void
    {
        echo "Items in cart:\n";
        echo "------------------------------------\n";
        foreach ($user->getCart()->getItems() as $item) {
            echo $item->getCode() . " : " . $item->getName() . " : ₹" . $item->getPrice() . "\n";
        }
        echo "------------------------------------\n";
        echo "Grand total : ₹" . $user->getCart()->getTotalCost() . "\n";
    }
}
