<?php

require_once __DIR__ . '/BaseController.php';
require_once __DIR__ . '/../AppLayer/Services/AuthService.php';

class AuthController extends BaseController
{
    private AuthService $authService;

    public function __construct()
    {
        $this->authService = new AuthService();
    }

    public function register(): void
    {
        $data = $this->getRequestData();

        $result = $this->authService->register($data);

        $this->success($result, 201);
    }

    public function login(): void
    {
        $data = $this->getRequestData();

        $result = $this->authService->login(
            $data['E_mail'] ?? '',
            $data['Password'] ?? '',
            $data['type'] ?? 'user'
        );

        $this->success($result);
    }
}
