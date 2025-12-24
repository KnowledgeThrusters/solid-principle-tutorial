<?php

interface DiscountRule {
    public function apply($amount);
}