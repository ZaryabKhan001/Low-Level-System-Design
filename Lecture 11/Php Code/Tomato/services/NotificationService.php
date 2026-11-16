<?php

namespace Services;

use Models\Order;

class NotificationService
{
    public static function notify(Order $order): void
    {
        echo "\nNotification: New " . $order->getType() . " order placed!\n";
        echo "---------------------------------------------\n";
        echo "Order ID: " . $order->getOrderId() . "\n";
        echo "Customer: " . $order->getUser()->getName() . "\n";
        echo "Restaurant: " . $order->getRestaurant()->getName() . "\n";
        echo "Items Ordered:\n";

        foreach ($order->getItems() as $item) {
            echo "   - " . $item->getName() . " (₹" . $item->getPrice() . ")\n";
        }

        echo "Total: ₹" . $order->getTotal() . "\n";
        echo "Scheduled For: " . $order->getScheduled() . "\n";
        echo "Payment: Done\n";
        echo "---------------------------------------------\n";
    }
}
