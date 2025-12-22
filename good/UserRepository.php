<?php

class UserRepository
{
    public function save($data)
    {
        // 2. Save to DB
        $conn = new mysqli("localhost", "root", "", "app");
        $conn->query(
            "INSERT INTO users (email) VALUES ('{$data['email']}')"
        );
    }
}
