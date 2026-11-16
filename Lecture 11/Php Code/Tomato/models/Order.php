<?php

namespace Models;

use Strategies\PaymentStrategy;

abstract class Order
{
    private static int $nextOrderId = 0;
    protected int $orderId;
    protected ?User $user = null;
    protected ?Restaurant $restaurant = null;
    protected array $items = [];
    protected ?PaymentStrategy $paymentStrategy = null;
    protected float $total = 0.0;
    protected string $scheduled = '';

    public function __construct()
    {
        $this->orderId = ++self::$nextOrderId;
    }

    public function processPayment(): bool
    {
        if ($this->paymentStrategy === null) {
            echo "Please choose a payment mode first\n";
            return false;
        }

        $this->paymentStrategy->pay($this->total);
        return true;
    }


    abstract public function getType(): string;


    public function getOrderId(): int
    {
        return $this->orderId;
    }

    public function setUser(User $u): void
    {
        $this->user = $u;
    }

    public function getUser(): ?User
    {
        return $this->user;
    }

    public function setRestaurant(Restaurant $r): void
    {
        $this->restaurant = $r;
    }

    public function getRestaurant(): ?Restaurant
    {
        return $this->restaurant;
    }

    public function setItems(array $items): void
    {
        $this->items = $items;
        $this->total = 0.0;

        foreach ($this->items as $item) {
            $this->total += $item->getPrice();
        }
    }

    public function getItems(): array
    {
        return $this->items;
    }

    public function setPaymentStrategy(PaymentStrategy $p): void
    {
        $this->paymentStrategy = $p;
    }

    public function setScheduled(string $s): void
    {
        $this->scheduled = $s;
    }

    public function getScheduled(): string
    {
        return $this->scheduled;
    }

    public function getTotal(): float
    {
        return $this->total;
    }

    public function setTotal(float $total): void
    {
        $this->total = $total;
    }
}
