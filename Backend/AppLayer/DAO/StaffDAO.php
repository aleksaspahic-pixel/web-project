<?php

require_once __DIR__ . '/BaseDAO.php';

class StaffDAO extends BaseDAO
{
    public function __construct()
    {
        parent::__construct('Staff', 'StaffID', [
            'StaffID', 'CinemasID', 'Name', 'Surname',
            'Job_Title', 'Username', 'password', 'E_mail', 'Phone'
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

    public function getByCinemaId(int $cinemaId): array
    {
        return $this->getByColumn('CinemasID', $cinemaId);
    }
}
