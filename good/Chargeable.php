<?php

interface Chargeable
{
    public function charge(float $amount): bool;
}
