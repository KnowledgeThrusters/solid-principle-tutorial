<?php

class FreePaymentGateway implements PaymentGateway
{
    public function charge(float $amount): bool
    {
        throw new Exception("Free users cannot be charged");
    }
}
