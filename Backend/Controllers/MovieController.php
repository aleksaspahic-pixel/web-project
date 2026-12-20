<?php

require_once __DIR__ . '/BaseController.php';
require_once __DIR__ . '/../AppLayer/Services/MovieService.php';

class MovieController extends BaseController
{
    private MovieService $movieService;

    public function __construct()
    {
        $this->movieService = new MovieService();
    }

    public function getAll(): void
    {
        $this->success($this->movieService->getAll());
    }

    public function getById(int $id): void
    {
        $movie = $this->movieService->getById($id);

        if (!$movie) {
            $this->error('Movie not found', 404);
            return;
        }

        $this->success($movie);
    }

    public function getByTitle(): void
    {
        $title = Flight::request()->query['title'] ?? '';

        $this->success(
            $this->movieService->getByTitle($title)
        );
    }

    public function getByGenre(): void
    {
        $genre = Flight::request()->query['genre'] ?? '';

        $this->success(
            $this->movieService->getByGenre($genre)
        );
    }

    public function create(): void
    {
        $data = $this->getRequestData();

        $result = $this->movieService->create($data);

        $this->success($result, 201);
    }

    public function update(int $id): void
    {
        $data = $this->getRequestData();

        $result = $this->movieService->update($id, $data);

        $this->success($result);
    }

    public function delete(int $id): void
    {
        $result = $this->movieService->delete($id);

        $this->success($result);
    }
}
