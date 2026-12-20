<?php

require_once __DIR__ . '/BaseService.php';
require_once __DIR__ . '/../DAO/UserDAO.php';

class UserService extends BaseService
{
    private UserDAO $userDAO;

    public function __construct()
    {
        $this->userDAO = new UserDAO();
    }

    public function getAll(): array
    {
        $users = $this->userDAO->getAll();

        foreach ($users as &$user) {
            unset($user['Password']);
        }

        return $users;
    }

    public function getById(int $id): array|false
    {
        $this->validateId($id);

        $user = $this->userDAO->getById($id);

        if ($user) {
            unset($user['Password']);
        }

        return $user;
    }

    public function getProfile(int $userId): array|false
    {
        return $this->getById($userId);
    }

    public function updateProfile(
        int $userId,
        array $data
    ): bool {
        $this->validateId($userId);

        if (!$this->userDAO->getById($userId)) {
            throw new RuntimeException("User not found.");
        }

        $allowed = [
            'Name',
            'Surname',
            'Username',
            'E_mail',
            'Phone'
        ];

        $data = $this->filterFields($data, $allowed);

        if (isset($data['E_mail'])) {
            $this->validateEmail($data['E_mail']);

            $existing = $this->userDAO->getByEmail(
                $data['E_mail']
            );

            foreach ($existing as $user) {
                if ((int)$user['UsersID'] !== $userId) {
                    throw new RuntimeException(
                        "Email is already in use."
                    );
                }
            }
        }

        if (isset($data['Username'])) {
            $existing = $this->userDAO->getByUsername(
                $data['Username']
            );

            foreach ($existing as $user) {
                if ((int)$user['UsersID'] !== $userId) {
                    throw new RuntimeException(
                        "Username is already in use."
                    );
                }
            }
        }

        return $this->userDAO->update($userId, $data);
    }

    public function updatePassword(
        int $userId,
        string $currentPassword,
        string $newPassword
    ): bool {
        $this->validateId($userId);

        $user = $this->userDAO->getById($userId);

        if (!$user) {
            throw new RuntimeException("User not found.");
        }

        if (!password_verify(
            $currentPassword,
            $user['Password']
        )) {
            throw new InvalidArgumentException(
                "Current password is incorrect."
            );
        }

        if (strlen($newPassword) < 8) {
            throw new InvalidArgumentException(
                "New password must contain at least 8 characters."
            );
        }

        $hashedPassword = password_hash(
            $newPassword,
            PASSWORD_DEFAULT
        );

        return $this->userDAO->update(
            $userId,
            ['Password' => $hashedPassword]
        );
    }

    public function delete(int $userId): bool
    {
        $this->validateId($userId);

        if (!$this->userDAO->getById($userId)) {
            throw new RuntimeException("User not found.");
        }

        return $this->userDAO->delete($userId);
    }
}
