<?php

class CashOnDelivery implements Chargeable
{
    public function charge(float $amount): bool
    {
        echo "COD order placed for ₹$amount\n";
        return true;
    }
}
