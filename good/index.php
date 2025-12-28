<?php

require 'Chargeable.php';
require 'Refundable.php';
require 'Subscribable.php';
require 'StripePayment.php';
require 'CashOnDelivery.php';

function processRefund(Refundable $processor)
{
    $processor->refund(500);
}

function processCharge(Chargeable $processor)
{
    $processor->charge(500);
}
processCharge(new CashOnDelivery()); 
processCharge(new StripePayment()); 


processRefund(new StripePayment());

