<?php

class CheckoutService
{
    private PaymentGateway $payment;

    public function __construct()
    {
        // ❌ DIP FAILS HERE
        $this->payment = new StripePayment();
    }

    public function checkout(float $amount): void
    {
        $this->payment->charge($amount);
        echo "Order placed\n";
    }
}
