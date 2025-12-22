<?php

class UserService
{
    private $repo;
    private $emailService;
    private $logger;

    public function __construct(
        UserRepository $repo,
        EmailService $emailService,
        Logger $logger
    ) {
        $this->repo = $repo;
        $this->emailService = $emailService;
        $this->logger = $logger;
    }
    public function register($data)
    {
        // 1. Validate
        if (empty($data['email'])) {
            throw new Exception("Email required");
        }

        $this->repo->save($data['email']);
        $this->emailService->sendWelcomeMail($data['email']);
        $this->logger->log($data['email']);
    }
}
