<?php

require_once __DIR__ . '/BaseDAO.php';

class AuditoriumDAO extends BaseDAO
{
    public function __construct()
    {
        parent::__construct(
            'Auditoriums',
            'AuditoriumsID',
            [
                'AuditoriumsID',
                'CinemasID',
                'Auditorium_No'
            ]
        );
    }

    
    public function getByCinemaId(int $cinemaId): array
    {
        return $this->getByColumn('CinemasID', $cinemaId);
    }
}