<?php

class StripeGateway implements PaymentGateway
{
    public function charge(float $amount): bool
    {
        echo "Stripe charged ₹$amount\n";
        return true;
    }
}
