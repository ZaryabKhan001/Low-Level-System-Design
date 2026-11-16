<?php

namespace Factories;

use Models\{User, Cart, Restaurant, Order};
use Strategies\PaymentStrategy;

interface OrderFactory
{
    public function createOrder(
        User $user,
        Cart $cart,
        Restaurant $restaurant,
        array $menuItems,
        PaymentStrategy $paymentStrategy,
        float $totalCost,
        string $orderType
    ): Order;
}
