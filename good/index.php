<?php

require 'PaymentGateway.php';
require 'StripePayment.php';
require 'CheckoutService.php';

$stripe = new StripePayment();
$checkout = new CheckoutService($stripe);
$checkout->checkout(1000);
