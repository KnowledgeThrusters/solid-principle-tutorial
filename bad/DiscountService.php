<?php

class DiscountService {
    public function apply($type, $amount) {
        if ($type === 'festival') {
            return $amount * 0.9;
        }
        if ($type === 'employee') {
            return $amount * 0.8;
        }
        if ($type === 'premium') {
            return $amount * 0.85;
        }
        return $amount;
    }
}
