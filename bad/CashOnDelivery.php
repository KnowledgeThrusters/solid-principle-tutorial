<?php

class CashOnDelivery implements PaymentProcessor
{
    public function charge(float $amount): bool
    {
        echo "COD order placed for ₹$amount\n";
        return true;
    }

    public function refund(float $amount): bool
    {
        throw new Exception("COD refunds not supported");
    }

    public function createSubscription(): bool
    {
        throw new Exception("COD subscriptions not supported");
    }
}
