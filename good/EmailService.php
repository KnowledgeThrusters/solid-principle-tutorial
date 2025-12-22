<?php

class EmailService
{
    public function sendWelcomeMail($email)
    {
         // 3. Send Email
        mail($email, "Welcome", "Thanks for joining!");
    }
}