<?php

class StripePayment implements Chargeable, Refundable, Subscribable
{
    public function charge(float $amount): bool
    {
        echo "Stripe charged ₹$amount\n";
        return true;
    }

    public function refund(float $amount): bool
    {
        echo "Stripe refunded ₹$amount\n";
        return true;
    }

    public function createSubscription(): bool
    {
        echo "Stripe subscription created\n";
        return true;
    }
}
