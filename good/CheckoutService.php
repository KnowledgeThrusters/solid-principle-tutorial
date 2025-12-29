<?php

class CheckoutService
{
    private PaymentGateway $payment;

    public function __construct(PaymentGateway $payment)
    {
        $this->payment = $payment;
    }

    public function checkout(float $amount): void
    {
        $this->payment->charge($amount);
        echo "Order placed\n";
    }
}
