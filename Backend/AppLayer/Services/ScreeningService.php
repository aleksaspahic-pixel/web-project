<?php

require_once __DIR__ . '/BaseService.php';
require_once __DIR__ . '/../DAO/ScreeningDAO.php';
require_once __DIR__ . '/../DAO/MovieDAO.php';
require_once __DIR__ . '/../DAO/AuditoriumDAO.php';

class ScreeningService extends BaseService
{
    private ScreeningDAO $screeningDAO;
    private MovieDAO $movieDAO;
    private AuditoriumDAO $auditoriumDAO;

    public function __construct()
    {
        $this->screeningDAO = new ScreeningDAO();
        $this->movieDAO = new MovieDAO();
        $this->auditoriumDAO = new AuditoriumDAO();
    }

    public function getAll(): array
    {
        return $this->screeningDAO->getAll();
    }

    public function getById(int $id): array|false
    {
        $this->validateId($id);

        return $this->screeningDAO->getById($id);
    }

    public function getByMovieId(int $movieId): array
    {
        $this->validateId($movieId);

        return $this->screeningDAO->getByMovieId($movieId);
    }

    public function getByAuditoriumId(
        int $auditoriumId
    ): array {
        $this->validateId($auditoriumId);

        return $this->screeningDAO
            ->getByAuditoriumId($auditoriumId);
    }

    public function getByDate(string $date): array
    {
        $parsedDate = DateTime::createFromFormat(
            'Y-m-d',
            $date
        );

        if (
            !$parsedDate ||
            $parsedDate->format('Y-m-d') !== $date
        ) {
            throw new InvalidArgumentException(
                'Invalid date.'
            );
        }

        return $this->screeningDAO->getByDate($date);
    }

    public function create(array $data): bool
    {
        return $this->saveScreening($data);
    }

    private function saveScreening(array $data, ?int $id = null): bool
    {
        $this->validateRequiredFields(
            $data,
            [
                'AuditoriumsID',
                'MoviesID',
                'Projection_Date',
                'Start_time',
                'price'
            ]
        );

        $movieId = filter_var(
            $data['MoviesID'],
            FILTER_VALIDATE_INT
        );

        $auditoriumId = filter_var(
            $data['AuditoriumsID'],
            FILTER_VALIDATE_INT
        );

        if (
            $movieId === false ||
            $movieId < 1 ||
            $auditoriumId === false ||
            $auditoriumId < 1
        ) {
            throw new InvalidArgumentException(
                'Invalid movie or auditorium.'
            );
        }

        $movie = $this->movieDAO->getById($movieId);

        if (!$movie || (int)$movie['Duration'] <= 0) {
            throw new InvalidArgumentException(
                'Movie not found or duration is invalid.'
            );
        }

        $date = (string)$data['Projection_Date'];

        $startText = str_replace(
            'T',
            ' ',
            (string)$data['Start_time']
        );

        if (
            preg_match(
                '/^\d{2}:\d{2}(:\d{2})?$/',
                $startText
            )
        ) {
            $startText = $date . ' ' . $startText;
        }

        if (
            preg_match(
                '/^\d{4}-\d{2}-\d{2} \d{2}:\d{2}$/',
                $startText
            )
        ) {
            $startText .= ':00';
        }

        $start = DateTimeImmutable::createFromFormat(
            '!Y-m-d H:i:s',
            $startText
        );

        if (
            !$start ||
            $start->format('Y-m-d H:i:s') !== $startText ||
            $start->format('Y-m-d') !== $date
        ) {
            throw new InvalidArgumentException(
                'Invalid screening date or time.'
            );
        }

        $price = $data['price'];

        if (
            !is_numeric($price) ||
            (float)$price < 0 ||
            (float)$price > 99999999.99
        ) {
            throw new InvalidArgumentException(
                'Invalid screening price.'
            );
        }

        $end = $start->modify(
            '+' . (int)$movie['Duration'] . ' minutes'
        );

        return $this->screeningDAO->withAuditoriumLock(
            $auditoriumId,

            function () use ($auditoriumId, $movieId, $start, $end, $date, $price, $id): bool {

                if ($id !== null) {
                    $this->assertUnbooked($id);
                }

                $existingScreenings = $this->screeningDAO
                    ->getScheduleIntervals($auditoriumId);

                foreach ($existingScreenings as $existing) {

                    if ($id !== null && (int)$existing['ScreeningsID'] === $id) {
                        continue;
                    }

                    $existingStart = new DateTimeImmutable(
                        $existing['Start_time']
                    );

                    $existingEnd = $existingStart->modify(
                        '+' . (int)$existing['Duration'] . ' minutes'
                    );

                    if (
                        $start < $existingEnd &&
                        $end > $existingStart
                    ) {
                        throw new RuntimeException(
                            'This auditorium is occupied during the selected screening time.',
                            409
                        );
                    }
                }
                $values = [
                    'AuditoriumsID' => $auditoriumId,
                    'MoviesID' => $movieId,
                    'Projection_Date' => $date,
                    'Start_time' => $start->format('Y-m-d H:i:s'),
                    'price' => number_format((float)$price, 2, '.', '')
                ];

                return $id === null
                    ? $this->screeningDAO->insert($values)
                    : $this->screeningDAO->update($id, $values);
            }
        );
    }

    public function update(int $id, array $data): bool
    {
        $this->validateId($id);

        $existing = $this->screeningDAO->getById($id);

        if (!$existing) {
            throw new InvalidArgumentException(
                'Screening not found.'
            );
        }

        $allowed = [
            'AuditoriumsID',
            'MoviesID',
            'Projection_Date',
            'Start_time',
            'price'
        ];

        $data = $this->filterFields($data, $allowed);

        return $this->saveScreening(
            array_replace($existing, $data),
            $id
        );
    }


    public function delete(int $id): bool
    {
        $this->validateId($id);

        $existing = $this->screeningDAO->getById($id);

        if (!$existing) {
            throw new InvalidArgumentException(
                'Screening not found.'
            );
        }

        return $this->screeningDAO->withAuditoriumLock(
            (int)$existing['AuditoriumsID'],
            function () use ($id): bool {
                $this->assertUnbooked($id);

                return $this->screeningDAO->delete($id);
            }
        );
    }

    private function assertUnbooked(int $id): void
    {
        if (!$this->screeningDAO->lockById($id)) {
            throw new InvalidArgumentException(
                'Screening not found.'
            );
        }

        if ($this->screeningDAO->hasTickets($id)) {
            throw new RuntimeException(
                'This screening has purchased tickets.',
                409
            );
        }
    }
}