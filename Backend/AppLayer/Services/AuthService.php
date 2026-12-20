<?php

require_once __DIR__ . '/BaseService.php';
require_once __DIR__ . '/../DAO/UserDAO.php';
require_once __DIR__ . '/../DAO/StaffDAO.php';
require_once __DIR__ . '/../../config/Config.php';


use Firebase\JWT\JWT;

class AuthService extends BaseService
{
private UserDAO $userDAO;
private StaffDAO $staffDAO;

public function __construct()
{
    $this->userDAO = new UserDAO();
    $this->staffDAO = new StaffDAO();
}

    public function register(array $data): array
    {
        $this->validateRequiredFields(
            $data,
            [
                'Name',
                'Surname',
                'Username',
                'Password',
                'E_mail',
                'Phone'
            ]
        );

        $this->validateEmail($data['E_mail']);

        if ($this->userDAO->getByEmail($data['E_mail'])) {
            throw new RuntimeException(
                "Email is already registered."
            );
        }

        if ($this->userDAO->getByUsername($data['Username'])) {
            throw new RuntimeException(
                "Username is already taken."
            );
        }

        $data['Password'] = password_hash(
            $data['Password'],
            PASSWORD_DEFAULT
        );

        $this->userDAO->insert($data);

        $users = $this->userDAO->getByEmail($data['E_mail']);
        $user = $users[0] ?? null;

        if (!$user) {
            throw new RuntimeException(
                "User registration failed."
            );
        }

        unset($user['Password']);

        return [
            'token' => $this->generateToken($user),
            'user' => $user
        ];
    }

    public function login(
        string $email,
        string $password,
        string $type = 'user'
    ): array {

        if ($type === 'user') {

            $users = $this->userDAO->getByEmail($email);
            $user = $users[0] ?? null;

        } elseif ($type === 'staff') {

            $staff = $this->staffDAO->getByEmail($email);
            $user = $staff[0] ?? null;

        } else {
            throw new InvalidArgumentException(
                "Invalid account type."
            );
        }

        $passwordHash = $user['Password']
            ?? $user['password']
            ?? '';

        if (
            !$user ||
            !password_verify($password, $passwordHash)
        ) {
            throw new RuntimeException(
                "Invalid email or password.",
                401
            );
        }

        unset($user['Password'], $user['password']);

        return [
            'token' => $this->generateToken($user),
            'user' => $user
        ];
    }

    private function generateToken(array $user): string
    {
        $issuedAt = time();

        $payload = [
            'iss' => 'multiplex-api',
            'iat' => $issuedAt,
            'exp' => $issuedAt + Config::JWT_EXPIRATION,
            'email' => $user['E_mail']
        ];

        if (isset($user['UsersID'])) {

            $payload['user_id'] = (int)$user['UsersID'];

        } elseif (isset($user['StaffID'])) {

            $payload['staff_id'] = (int)$user['StaffID'];
            $payload['job_title'] = $user['Job_Title'];
            $payload['cinema_id'] = (int)$user['CinemasID'];

        } else {
            throw new RuntimeException(
                "Invalid account."
            );
        }

        return JWT::encode(
            $payload,
            Config::JWT_SECRET,
            'HS256'
        );
    }
}
