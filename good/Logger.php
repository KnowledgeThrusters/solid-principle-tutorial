<?php

class Logger
{
    public function log($data)
    {
        // 4. Log activity
        file_put_contents(
            "log.txt",
            "User registered: {$data['email']}\n",
            FILE_APPEND
        );
    }
}