<?php

namespace Strategies;

class CreditCardPaymentStrategy implements PaymentStrategy
{
    private string $cardNumber;
    public function __construct(string $cardNumber)
    {
        $this->cardNumber = $cardNumber;
    }
    public function pay(float $amount): void
    {
        echo "Paid ₹" . $amount . " using Credit Card (" . $this->cardNumber . ")\n";
    }
}
