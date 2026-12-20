<?php

require_once __DIR__ . '/BaseDAO.php';

class ScreeningDAO extends BaseDAO
{
    public function __construct()
    {
        parent::__construct(
            'Screenings',
            'ScreeningsID',
            [
                'ScreeningsID',
                'AuditoriumsID',
                'MoviesID',
                'Projection_Date',
                'Start_time',
                'price'
            ]
        );
    }

    public function getByMovieId(int $movieId): array
    {
        return $this->getByColumn('MoviesID', $movieId);
    }

    public function getByAuditoriumId(
        int $auditoriumId
    ): array {
        return $this->getByColumn(
            'AuditoriumsID',
            $auditoriumId
        );
    }

    public function getByDate(string $date): array
    {
        return $this->getByColumn(
            'Projection_Date',
            $date
        );
    }

    public function withAuditoriumLock(
        int $auditoriumId,
        callable $operation
    ): bool {
        $ownsTransaction = !$this->connection->inTransaction();

        if (
            $ownsTransaction &&
            !$this->connection->beginTransaction()
        ) {
            throw new RuntimeException(
                'Could not start screening transaction.'
            );
        }

        try {
            $stmt = $this->connection->prepare(
                'SELECT AuditoriumsID
                 FROM Auditoriums
                 WHERE AuditoriumsID = :id
                 FOR UPDATE'
            );

            $stmt->execute([
                'id' => $auditoriumId
            ]);

            if (!$stmt->fetch()) {
                throw new InvalidArgumentException(
                    'Auditorium not found.'
                );
            }

            $stmt->closeCursor();

            if ($operation() !== true) {
                throw new RuntimeException(
                    'Could not create screening.'
                );
            }

            if (
                $ownsTransaction &&
                !$this->connection->commit()
            ) {
                throw new RuntimeException(
                    'Could not commit screening.'
                );
            }

            return true;

        } catch (Throwable $exception) {
            if (
                $ownsTransaction &&
                $this->connection->inTransaction()
            ) {
                $this->connection->rollBack();
            }

            throw $exception;
        }
    }

    public function getScheduleIntervals(
        int $auditoriumId
    ): array {
        $stmt = $this->connection->prepare(
            'SELECT s.ScreeningsID, s.Start_time, m.Duration
             FROM Screenings s
             JOIN Movies m ON m.MoviesID = s.MoviesID
             WHERE s.AuditoriumsID = :id
             FOR UPDATE'
        );

        $stmt->execute([
            'id' => $auditoriumId
        ]);

        return $stmt->fetchAll();
    }

    public function lockById(int $id): array|false
    {
        $stmt = $this->connection->prepare(
            'SELECT * FROM Screenings
            WHERE ScreeningsID = :id FOR UPDATE'
        );

        $stmt->execute(['id' => $id]);

        return $stmt->fetch();
    }

    public function hasTickets(int $id): bool
    {
        $stmt = $this->connection->prepare(
            'SELECT TicketID FROM Ticket
            WHERE ScreeningsID = :id LIMIT 1 FOR UPDATE'
        );

        $stmt->execute(['id' => $id]);

        return (bool)$stmt->fetch();
    }
}