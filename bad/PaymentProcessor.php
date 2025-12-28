<?php

interface PaymentProcessor
{
    public function charge(float $amount): bool;
    public function refund(float $amount): bool;
    public function createSubscription(): bool;
}
