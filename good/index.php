<?php

require 'DiscountRule.php';
require 'FestiveService.php';
require 'EmployeeService.php';
require 'PremiumDiscountService.php';
require 'DiscountService.php';

$service = new DiscountService();

$amount = 1000;

echo "Festival Discount: ";
echo $service->calculate(new FestiveService(), $amount);
echo PHP_EOL;

echo "Employee Discount: ";
echo $service->calculate(new EmployeeService(), $amount);
echo PHP_EOL;

echo "Premium Discount: ";
echo $service->calculate(new PremiumDiscountService(), $amount);
echo PHP_EOL;
