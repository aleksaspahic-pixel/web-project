<?php

require_once __DIR__ . '/BaseService.php';
require_once __DIR__ . '/../DAO/CinemaDAO.php';

class CinemaService extends BaseService
{
    private CinemaDAO $cinemaDAO;

    public function __construct()
    {
        $this->cinemaDAO = new CinemaDAO();
    }

    public function getAll(): array
    {
        return $this->cinemaDAO->getAll();
    }

    public function getById(int $id): array|false
    {
        $this->validateId($id);

        return $this->cinemaDAO->getById($id);
    }

    public function getByCity(string $city): array
    {
        return $this->cinemaDAO->getByCity($city);
    }

    public function create(array $data): bool
    {
        $this->validateRequiredFields(
            $data,
            ['city', 'Address', 'Num_Of_Auditoriums']
        );

        if ((int)$data['Num_Of_Auditoriums'] <= 0) {
            throw new InvalidArgumentException(
                "A cinema must have at least one auditorium."
            );
        }

        $allowed = [
            'CinemasID',
            'city',
            'Address',
            'Director',
            'Num_Of_Auditoriums'
        ];

        return $this->cinemaDAO->insert(
            $this->filterFields($data, $allowed)
        );
    }

    public function update(int $id, array $data): bool
    {
        $this->validateId($id);

        if (!$this->cinemaDAO->getById($id)) {
            throw new RuntimeException("Cinema not found.");
        }

        $allowed = [
            'city',
            'Address',
            'Director',
            'Num_Of_Auditoriums'
        ];

        return $this->cinemaDAO->update(
            $id,
            $this->filterFields($data, $allowed)
        );
    }

    public function delete(int $id): bool
    {
        $this->validateId($id);

        if (!$this->cinemaDAO->getById($id)) {
            throw new RuntimeException("Cinema not found.");
        }

        return $this->cinemaDAO->delete($id);
    }
}
