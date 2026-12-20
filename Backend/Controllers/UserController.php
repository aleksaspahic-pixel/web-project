<?php

require_once __DIR__ . '/BaseController.php';
require_once __DIR__ . '/../AppLayer/Services/UserService.php';

class UserController extends BaseController
{
    private UserService $userService;

    public function __construct()
    {
        $this->userService = new UserService();
    }

    public function getAll(): void
    {
        $this->success($this->userService->getAll());
    }

    public function getById(int $id): void
    {
        $user = $this->userService->getById($id);

        if (!$user) {
            $this->error('User not found', 404);
            return;
        }

        $this->success($user);
    }

    public function updateProfile(int $id): void
    {
        $data = $this->getRequestData();

        $result = $this->userService->updateProfile($id, $data);

        $this->success($result);
    }

    public function updatePassword(int $id): void
    {
        $data = $this->getRequestData();

        $result = $this->userService->updatePassword(
            $id,
            $data['CurrentPassword'] ?? '',
            $data['NewPassword'] ?? ''
        );

        $this->success($result);
    }

    public function delete(int $id): void
    {
        $result = $this->userService->delete($id);

        $this->success($result);
    }
}
