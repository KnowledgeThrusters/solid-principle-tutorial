<?php

class UserService
{
    public function register($data)
    {
        // 1. Validate
        if (empty($data['email'])) {
            throw new Exception("Email required");
        }

        // 2. Save to DB
        $conn = new mysqli("localhost", "root", "", "app");
        $conn->query(
            "INSERT INTO users (email) VALUES ('{$data['email']}')"
        );

        // 3. Send Email
        mail($data['email'], "Welcome", "Thanks for joining!");

        // 4. Log activity
        file_put_contents(
            "log.txt",
            "User registered: {$data['email']}\n",
            FILE_APPEND
        );
    }
}
