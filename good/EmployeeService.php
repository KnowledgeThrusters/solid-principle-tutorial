<?php
require("DiscountRule.php");

class EmployeeService implements DiscountRule{
    public function apply($amount) {
        return $amount * 0.8;
    }
}
