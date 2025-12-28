<?php

require 'PaymentProcessor.php';
require 'StripePayment.php';
require 'CashOnDelivery.php';

function processRefund(PaymentProcessor $processor)
{
    $processor->refund(500);
}

processRefund(new StripePayment());
processRefund(new CashOnDelivery()); // 💥 runtime crash
