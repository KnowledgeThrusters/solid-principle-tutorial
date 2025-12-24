<?php
require("DiscountRule.php");

class PremiumDiscountService implements DiscountRule{
    public function apply($amount) {
        return $amount * 0.85;
    }
}
