<?php
require("DiscountRule.php");

class FestiveService implements DiscountRule{
    public function apply($amount) {
        return $amount * 0.9;
    }
}
