<?php

namespace Strategies;

class UpiPaymentStrategy implements PaymentStrategy
{
    private string $mobile;
    public function __construct(string $mobile)
    {
        $this->mobile = $mobile;
    }
    public function pay(float $amount): void
    {
        echo "Paid ₹" . $amount . " using UPI (" . $this->mobile . ")\n";
    }
}
