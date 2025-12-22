<?php

require 'UserRepository';
require 'Logger';
require 'EmailService';
require 'UserService';


$service = new UserService(
    new UserRepository(),
    new EmailService(),
    new Logger()
);

$service->register(['email' => 'kt@gmail.com']);