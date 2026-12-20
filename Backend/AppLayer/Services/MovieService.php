<?php

require_once __DIR__ . '/BaseService.php';
require_once __DIR__ . '/../DAO/MovieDAO.php';

class MovieService extends BaseService
{
    private MovieDAO $movieDAO;

    public function __construct()
    {
        $this->movieDAO = new MovieDAO();
    }

    public function getAll(): array
    {
        return $this->movieDAO->getAll();
    }

    public function getById(int $id): array|false
    {
        $this->validateId($id);

        return $this->movieDAO->getById($id);
    }

    public function getByTitle(string $title): array
    {
        return $this->movieDAO->getByTitle($title);
    }

    public function getByGenre(string $genre): array
    {
        return $this->movieDAO->getByGenre($genre);
    }

    public function create(array $data): bool
    {
        $this->validateRequiredFields(
            $data,
            ['Title', 'Genre', 'Duration']
        );

        if ((int)$data['Duration'] <= 0) {
            throw new InvalidArgumentException(
                "Movie duration must be positive."
            );
        }

        $allowed = [
            'MoviesID',
            'Title',
            'Producer',
            'Actors',
            'Description',
            'Genre',
            'Duration'
        ];

        return $this->movieDAO->insert(
            $this->filterFields($data, $allowed)
        );
    }

    public function update(int $id, array $data): bool
    {
        $this->validateId($id);

        if (!$this->movieDAO->getById($id)) {
            throw new RuntimeException("Movie not found.");
        }

        $allowed = [
            'Title',
            'Producer',
            'Actors',
            'Description',
            'Genre',
            'Duration'
        ];

        $data = $this->filterFields($data, $allowed);

        if (isset($data['Duration']) && (int)$data['Duration'] <= 0) {
            throw new InvalidArgumentException(
                "Movie duration must be positive."
            );
        }

        return $this->movieDAO->update($id, $data);
    }

    public function delete(int $id): bool
    {
        $this->validateId($id);

        if (!$this->movieDAO->getById($id)) {
            throw new RuntimeException("Movie not found.");
        }

        return $this->movieDAO->delete($id);
    }
}
