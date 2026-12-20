<?php

require_once __DIR__ . '/BaseDAO.php';

class UserDAO extends BaseDAO
{
    public function __construct()
    {
        parent::__construct('Users', 'UsersID', [
            'UsersID', 'Name', 'Surname', 'Username',
            'Password', 'E_mail', 'Phone'
        ]);
    }

    public function getByUsername(string $username): array
    {
        return $this->getByColumn('Username', $username);
    }

    public function getByEmail(string $email): array
    {
        return $this->getByColumn('E_mail', $email);
    }
}
