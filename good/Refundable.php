<?php

interface Refundable
{
    public function refund(float $amount): bool;
}
