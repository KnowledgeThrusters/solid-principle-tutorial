<?php

interface PaymentGateway
{
    public function charge(float $amount): bool;
}
