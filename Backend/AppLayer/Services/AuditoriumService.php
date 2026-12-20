<?php

require_once __DIR__ . '/BaseService.php';
require_once __DIR__ . '/../DAO/AuditoriumDAO.php';
require_once __DIR__ . '/../DAO/CinemaDAO.php';

class AuditoriumService extends BaseService
{
    private AuditoriumDAO $auditoriumDAO;
    private CinemaDAO $cinemaDAO;

    public function __construct()
    {
        $this->auditoriumDAO = new AuditoriumDAO();
        $this->cinemaDAO = new CinemaDAO();
    }

    public function getAll(): array
    {
        return $this->auditoriumDAO->getAll();
    }

    public function getById(int $id): array|false
    {
        $this->validateId($id);

        return $this->auditoriumDAO->getById($id);
    }

    public function getByCinemaId(int $cinemaId): array
    {
        $this->validateId($cinemaId);

        return $this->auditoriumDAO->getByCinemaId($cinemaId);
    }

    public function create(array $data): bool
    {
        $this->validateRequiredFields(
            $data,
            ['CinemasID', 'Auditorium_No']
        );

        $cinemaId = (int)$data['CinemasID'];

        if (!$this->cinemaDAO->getById($cinemaId)) {
            throw new RuntimeException("Cinema not found.");
        }

        if ((int)$data['Auditorium_No'] <= 0) {
            throw new InvalidArgumentException(
                "Auditorium number must be positive."
            );
        }

        return $this->auditoriumDAO->insert([
            'CinemasID' => $cinemaId,
            'Auditorium_No' => (int)$data['Auditorium_No']
        ]);
    }

    public function update(int $id, array $data): bool
    {
        $this->validateId($id);

        if (!$this->auditoriumDAO->getById($id)) {
            throw new RuntimeException("Auditorium not found.");
        }

        $allowed = ['CinemasID', 'Auditorium_No'];
        $data = $this->filterFields($data, $allowed);

        if (isset($data['CinemasID'])) {
            if (!$this->cinemaDAO->getById((int)$data['CinemasID'])) {
                throw new RuntimeException("Cinema not found.");
            }
        }

        return $this->auditoriumDAO->update($id, $data);
    }

    public function delete(int $id): bool
    {
        $this->validateId($id);

        if (!$this->auditoriumDAO->getById($id)) {
            throw new RuntimeException("Auditorium not found.");
        }

        return $this->auditoriumDAO->delete($id);
    }
}
