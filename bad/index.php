<?php

require 'PaymentGateway.php';
require 'StripePayment.php';
require 'CheckoutService.php';

$checkout = new CheckoutService();
$checkout->checkout(1000);
