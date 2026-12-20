<?php

require_once __DIR__ . '/BaseDAO.php';

class MovieDAO extends BaseDAO
{
    public function __construct()
    {
        parent::__construct(
            'Movies',
            'MoviesID',
            [
                'MoviesID',
                'Title',
                'Producer',
                'Actors',
                'Description',
                'Genre',
                'Duration'
            ]
        );
    }

    public function getByTitle(string $title): array
    {
        $normalize = function (string $value): string {
            return preg_replace(
                '/[^\p{L}\p{N}]+/u',
                '',
                strtolower(trim($value))
            );
        };

        $searchTitle = $normalize($title);

        if ($searchTitle === '') {
            return [];
        }

        return array_values(array_filter(
            $this->getAll(),
            fn($movie) =>
                $normalize($movie['Title']) === $searchTitle
        ));
    }

    public function getByGenre(string $genre): array
    {
        return $this->getByColumn('Genre', $genre);
    }

    public function getByProducer(string $producer): array
    {
        return $this->getByColumn('Producer', $producer);
    }

    public function insertAndSchedule(
        array $movie,
        callable $schedule
    ): bool {
        if (!$this->connection->beginTransaction()) {
            throw new RuntimeException(
                'Could not start movie import transaction.'
            );
        }

        try {
            if (!$this->insert($movie)) {
                throw new RuntimeException(
                    'Could not import movie.'
                );
            }

            $movieId = (int)$this->connection->lastInsertId();

            if ($movieId < 1 || $schedule($movieId) !== true) {
                throw new RuntimeException(
                    'Could not create first screening.'
                );
            }

            if (!$this->connection->commit()) {
                throw new RuntimeException(
                    'Could not commit movie and screening.'
                );
            }

            return true;

        } catch (Throwable $exception) {
            if ($this->connection->inTransaction()) {
                $this->connection->rollBack();
            }

            throw $exception;
        }
    }
}