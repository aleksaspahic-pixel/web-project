<?php

require_once __DIR__ . '/BaseDAO.php';

class SeatDAO extends BaseDAO
{
    public function __construct()
    {
        parent::__construct('Seats', 'SeatsID', [
            'SeatsID', 'AuditoriumsID', 'Row_No',
            'Seat_Num', 'Is_Premium'
        ]);
    }

    public function getByAuditoriumId(int $auditoriumId): array
    {
        return $this->getByColumn('AuditoriumsID', $auditoriumId);
    }

    public function getPremiumSeats(): array
    {
        return $this->getByColumn('Is_Premium', 1);
    }

    public function getByRow(string $row): array
    {
        return $this->getByColumn('Row_No', $row);
    }
}
