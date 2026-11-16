<?php

namespace Factories;

use Models\{User, Cart, Restaurant, Order, DeliveryOrder, PickupOrder};
use Strategies\PaymentStrategy;
use Utils\TimeUtils;

class NowOrderFactory implements OrderFactory
{
    public function createOrder(
        User $user,
        Cart $cart,
        Restaurant $restaurant,
        array $menuItems,
        PaymentStrategy $paymentStrategy,
        float $totalCost,
        string $orderType
    ): Order {
        $order = null;
        if ($orderType === 'Delivery') {
            $deliveryOrder = new DeliveryOrder();

            $deliveryOrder->setUserAddress($user->getAddress());
            $order = $deliveryOrder;
        } else if ($orderType === "Pickup") {
            $pickupOrder = new PickupOrder();

            $pickupOrder->setRestaurantAddress($restaurant->getLocation());
            $order = $pickupOrder;
        } else {
            throw new \InvalidArgumentException("Invalid order type");
        }

        $order->setUser($user);
        $order->setRestaurant($restaurant);
        $order->setItems($menuItems);
        $order->setPaymentStrategy($paymentStrategy);
        $order->setScheduled(TimeUtils::getCurrentTime());   // "now" = the current time
        $order->setTotal($totalCost);

        return $order;
    }
}
