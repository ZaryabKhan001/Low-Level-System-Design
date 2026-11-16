<?php

namespace Managers;
use Models\Order;

class OrderManager
{
    private static ?OrderManager $instance = null;
    private array $orders = [];

    private function __construct()
    {
    }

    public static function getInstance(): OrderManager
    {
        if (self::$instance === null) {
            self::$instance = new OrderManager();
        }
        return self::$instance;
    }

    public function addOrder(Order $order): void
    {
        $this->orders[] = $order;
    }

    public function listOrders(): void
    {
        echo "\n--- All Orders ---\n";
        foreach ($this->orders as $order) {
            // getType() is polymorphic: "Delivery" or "Pickup" depending on the real object
            echo $order->getType() . " order for " . $order->getUser()->getName()
                . " | Total: ₹" . $order->getTotal()
                . " | At: " . $order->getScheduled() . "\n";
        }
    }
}
