<?php

require_once __DIR__ . '/BaseService.php';
require_once __DIR__ . '/../DAO/StaffDAO.php';

class StaffService extends BaseService
{
    private StaffDAO $staffDAO;

    public function __construct()
    {
        $this->staffDAO = new StaffDAO();
    }

    public function getAll(): array
    {
        $staff = $this->staffDAO->getAll();

        foreach ($staff as &$member) {
            unset($member['password']);
        }

        return $staff;
    }

    public function getById(int $id): array|false
    {
        $this->validateId($id);

        $staff = $this->staffDAO->getById($id);

        if ($staff) {
            unset($staff['password']);
        }

        return $staff;
    }

    public function getByCinemaId(int $cinemaId): array
    {
        $this->validateId($cinemaId);

        $staff = $this->staffDAO->getByCinemaId($cinemaId);

        foreach ($staff as &$member) {
            unset($member['password']);
        }

        return $staff;
    }

    public function create(array $data): bool
    {
        $this->validateRequiredFields(
            $data,
            [
                'CinemasID',
                'Name',
                'Surname',
                'Job_Title',
                'Username',
                'password',
                'E_mail',
                'Phone'
            ]
        );

        $this->validateEmail($data['E_mail']);

        if ($this->staffDAO->getByEmail($data['E_mail'])) {
            throw new RuntimeException(
                "Staff email is already registered."
            );
        }

        if ($this->staffDAO->getByUsername($data['Username'])) {
            throw new RuntimeException(
                "Staff username is already taken."
            );
        }

        if (strlen($data['password']) < 8) {
            throw new InvalidArgumentException(
                "Password must contain at least 8 characters."
            );
        }

        $data['password'] = password_hash(
            $data['password'],
            PASSWORD_DEFAULT
        );

        $allowed = [
            'StaffID',
            'CinemasID',
            'Name',
            'Surname',
            'Job_Title',
            'Username',
            'password',
            'E_mail',
            'Phone'
        ];

        return $this->staffDAO->insert(
            $this->filterFields($data, $allowed)
        );
    }

    public function update(int $id, array $data): bool
    {
        $this->validateId($id);

        if (!$this->staffDAO->getById($id)) {
            throw new RuntimeException("Staff member not found.");
        }

        $allowed = [
            'CinemasID',
            'Name',
            'Surname',
            'Job_Title',
            'Username',
            'E_mail',
            'Phone'
        ];

        $data = $this->filterFields($data, $allowed);

        if (isset($data['E_mail'])) {
            $this->validateEmail($data['E_mail']);

            foreach ($this->staffDAO->getByEmail($data['E_mail']) as $member) {
                if ((int)$member['StaffID'] !== $id) {
                    throw new RuntimeException(
                        "Email is already in use."
                    );
                }
            }
        }

        if (isset($data['Username'])) {
            foreach ($this->staffDAO->getByUsername($data['Username']) as $member) {
                if ((int)$member['StaffID'] !== $id) {
                    throw new RuntimeException(
                        "Username is already in use."
                    );
                }
            }
        }

        return $this->staffDAO->update($id, $data);
    }

    public function updatePassword(
        int $id,
        string $newPassword
    ): bool {
        $this->validateId($id);

        if (!$this->staffDAO->getById($id)) {
            throw new RuntimeException("Staff member not found.");
        }

        if (strlen($newPassword) < 8) {
            throw new InvalidArgumentException(
                "Password must contain at least 8 characters."
            );
        }

        return $this->staffDAO->update($id, [
            'password' => password_hash(
                $newPassword,
                PASSWORD_DEFAULT
            )
        ]);
    }

    public function delete(int $id): bool
    {
        $this->validateId($id);

        if (!$this->staffDAO->getById($id)) {
            throw new RuntimeException("Staff member not found.");
        }

        return $this->staffDAO->delete($id);
    }
}
