<?php

require_once __DIR__ . '/BaseService.php';
require_once __DIR__ . '/../DAO/SeatDAO.php';
require_once __DIR__ . '/../DAO/AuditoriumDAO.php';

class SeatService extends BaseService
{
    private SeatDAO $seatDAO;
    private AuditoriumDAO $auditoriumDAO;

    public function __construct()
    {
        $this->seatDAO = new SeatDAO();
        $this->auditoriumDAO = new AuditoriumDAO();
    }

    public function getAll(): array
    {
        return $this->seatDAO->getAll();
    }

    public function getById(int $id): array|false
    {
        $this->validateId($id);

        return $this->seatDAO->getById($id);
    }

    public function getByAuditoriumId(int $auditoriumId): array
    {
        $this->validateId($auditoriumId);

        return $this->seatDAO->getByAuditoriumId($auditoriumId);
    }

public function getPremiumSeats(int $auditoriumId): array
{
    $seats = $this->seatDAO->getPremiumSeats();

    return array_filter($seats, function ($seat) use ($auditoriumId) {
        return $seat['AuditoriumsID'] == $auditoriumId;
    });
}

    public function getByRow(string $row): array
    {
        return $this->seatDAO->getByRow($row);
    }

    public function create(array $data): bool
    {
        $this->validateRequiredFields(
            $data,
            ['AuditoriumsID', 'Row_No', 'Seat_Num', 'Is_Premium']
        );

        $auditoriumId = (int)$data['AuditoriumsID'];

        if (!$this->auditoriumDAO->getById($auditoriumId)) {
            throw new RuntimeException("Auditorium not found.");
        }

        if ((int)$data['Seat_Num'] <= 0) {
            throw new InvalidArgumentException(
                "Seat number must be positive."
            );
        }

        return $this->seatDAO->insert([
            'AuditoriumsID' => $auditoriumId,
            'Row_No' => $data['Row_No'],
            'Seat_Num' => (int)$data['Seat_Num'],
            'Is_Premium' => (bool)$data['Is_Premium']
        ]);
    }

    public function update(int $id, array $data): bool
    {
        $this->validateId($id);

        if (!$this->seatDAO->getById($id)) {
            throw new RuntimeException("Seat not found.");
        }

        $allowed = [
            'AuditoriumsID',
            'Row_No',
            'Seat_Num',
            'Is_Premium'
        ];

        $data = $this->filterFields($data, $allowed);

        if (isset($data['AuditoriumsID'])) {
            if (!$this->auditoriumDAO->getById(
                (int)$data['AuditoriumsID']
            )) {
                throw new RuntimeException("Auditorium not found.");
            }
        }

        return $this->seatDAO->update($id, $data);
    }

    public function delete(int $id): bool
    {
        $this->validateId($id);

        if (!$this->seatDAO->getById($id)) {
            throw new RuntimeException("Seat not found.");
        }

        return $this->seatDAO->delete($id);
    }
}
