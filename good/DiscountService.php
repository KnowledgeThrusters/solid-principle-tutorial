<?php

class DiscountService {
    public function calculate(DiscountRule $rule, $amount) {
        return $rule->apply($amount);
    }
}
