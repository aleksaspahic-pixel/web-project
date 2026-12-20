<?php

require_once __DIR__ . '/BaseService.php';
require_once __DIR__ . '/MovieService.php';
require_once __DIR__ . '/ScreeningService.php';
require_once __DIR__ . '/../DAO/MovieDAO.php';
require_once __DIR__ . '/../../config/Config.php';

class ExternalMovieService extends BaseService
{
    private string $apiUrl = 'https://www.omdbapi.com/';
    private MovieService $movieService;

    public function __construct()
    {
        $this->movieService = new MovieService();
    }

    private function makeRequest(array $params): array
    {
        $params['apikey'] = Config::OMDB_API_KEY;

        $url = $this->apiUrl . '?' . http_build_query($params);

        $curl = curl_init();

        curl_setopt_array($curl, [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 15,
            CURLOPT_CONNECTTIMEOUT => 5
        ]);

        $response = curl_exec($curl);

        if ($response === false) {
            $error = curl_error($curl);

            throw new RuntimeException(
                'OMDb connection failed: ' . $error
            );
        }

        $statusCode = curl_getinfo(
            $curl,
            CURLINFO_HTTP_CODE
        );

        if ($statusCode !== 200) {
            throw new RuntimeException(
                'OMDb returned HTTP status ' . $statusCode
            );
        }

        $result = json_decode($response, true);

        if (!is_array($result)) {
            throw new RuntimeException(
                'Invalid response from OMDb.'
            );
        }

        if (($result['Response'] ?? 'False') === 'False') {
            throw new RuntimeException(
                $result['Error'] ?? 'OMDb request failed.'
            );
        }

        return $result;
    }

    public function searchMovies(string $title): array
    {
        if (trim($title) === '') {
            throw new InvalidArgumentException(
                'Movie title cannot be empty.'
            );
        }

        return $this->makeRequest([
            's' => $title,
            'type' => 'movie'
        ]);
    }

    public function getMovieDetails(string $imdbId): array
    {
        if (!preg_match('/^tt\d+$/', $imdbId)) {
            throw new InvalidArgumentException(
                'Invalid IMDb ID.'
            );
        }

        return $this->makeRequest([
            'i' => $imdbId,
            'plot' => 'full'
        ]);
    }

    public function importMovie(
        string $imdbId,
        ?array $screening = null
    ): bool {
        $movie = $this->getMovieDetails($imdbId);

        $runtime = $movie['Runtime'] ?? '';

        preg_match('/\d+/', $runtime, $matches);

        $duration = isset($matches[0])
            ? (int)$matches[0]
            : 0;

        $movieData = [
            'Title' => $movie['Title'] ?? '',
            'Producer' => $movie['Director'] ?? '',
            'Actors' => $movie['Actors'] ?? '',
            'Description' => $movie['Plot'] ?? '',
            'Genre' => $movie['Genre'] ?? '',
            'Duration' => $duration
        ];

        $this->validateRequiredFields(
            $movieData,
            ['Title', 'Genre', 'Duration']
        );

        if ($duration <= 0) {
            throw new RuntimeException(
                'OMDb did not provide a valid movie runtime.'
            );
        }

        // Preserve the original import-only functionality.
        if ($screening === null) {
            return $this->movieService->create($movieData);
        }

        $movieDAO = new MovieDAO();

        if ($movieDAO->getByTitle($movieData['Title'])) {
            throw new RuntimeException(
                'This movie already exists. Schedule the existing catalogue movie.',
                409
            );
        }

        $screeningService = new ScreeningService();

        return $movieDAO->insertAndSchedule(
            $movieData,

            function (int $movieId) use (
                $screening,
                $screeningService
            ): bool {
                $screening['MoviesID'] = $movieId;

                return $screeningService->create(
                    $screening
                );
            }
        );
    }
}