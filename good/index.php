<?php

require 'PaymentGateway.php';
require 'StripeGateway.php';
require 'FreePaymentGateway.php';

function processPayment(PaymentGateway $gateway)
{
    // Caller TRUSTS the contract
    $gateway->charge(1000);
    echo "Payment processed successfully\n";
}

function processFreePayment(FreePaymentGateway $gateway)
{
    $gateway->activate(1000);
    echo "Free Payment processed successfully\n";
}

echo "---- Stripe Payment ----\n";
processPayment(new StripeGateway());

echo "\n---- Free Plan ----\n";
processFreePayment(new FreePaymentGateway()); 
