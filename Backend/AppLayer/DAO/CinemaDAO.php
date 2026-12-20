<?php

require_once __DIR__ . '/BaseDAO.php';

class CinemaDAO extends BaseDAO
{
    public function __construct()
    {
        parent::__construct(
            'Cinemas',
            'CinemasID',
            [
                'CinemasID',
                'city',
                'Address',
                'Director',
                'Num_Of_Auditoriums'
            ]
        );
    }
    public function getByCity(string $city): array
    {
        return $this->getByColumn('city', $city);
    }
}