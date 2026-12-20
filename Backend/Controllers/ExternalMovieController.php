<?php

require_once __DIR__ . '/BaseController.php';
require_once __DIR__ . '/../AppLayer/Services/ExternalMovieService.php';

class ExternalMovieController extends BaseController
{
    private ExternalMovieService $externalMovieService;

    public function __construct()
    {
        $this->externalMovieService =
            new ExternalMovieService();
    }

    public function search(): void
    {
        $title = Flight::request()->query['title'] ?? '';

        if (empty($title)) {
            $this->error(
                'Movie title is required',
                400
            );

            return;
        }

        $result = $this->externalMovieService
            ->searchMovies($title);

        $this->success($result);
    }

    public function getDetails(string $imdbId): void
    {
        $result = $this->externalMovieService
            ->getMovieDetails($imdbId);

        $this->success($result);
    }

    public function import(): void
    {
        $data = $this->getRequestData();

        $imdbId = $data['imdbID'] ?? '';

        if (!is_string($imdbId) || empty($imdbId)) {
            $this->error(
                'IMDb ID is required',
                400
            );

            return;
        }

        $screening = $data['Screening'] ?? null;

        if (
            array_key_exists('Screening', $data) &&
            !is_array($screening)
        ) {
            $this->error(
                'Screening must be an object.',
                400
            );

            return;
        }

        $result = $this->externalMovieService
            ->importMovie(
                $imdbId,
                $screening
            );

        $this->success($result, 201);
    }
}