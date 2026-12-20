<?php

require_once __DIR__ . '/BaseController.php';
require_once __DIR__ . '/../AppLayer/Services/ScreeningService.php';

class ScreeningController extends BaseController
{
    private ScreeningService $screeningService;

    public function __construct()
    {
        $this->screeningService = new ScreeningService();
    }

    public function getAll(): void
    {
        $this->success($this->screeningService->getAll());
    }

    public function getById(int $id): void
    {
        $this->success($this->screeningService->getById($id));
    }

    public function getByMovieId(int $movieId): void
    {
        $this->success(
            $this->screeningService->getByMovieId($movieId)
        );
    }

    public function getByAuditoriumId(int $auditoriumId): void
    {
        $this->success(
            $this->screeningService->getByAuditoriumId($auditoriumId)
        );
    }

    public function getByDate(): void
    {
        $date = Flight::request()->query['date'] ?? '';

        $this->success(
            $this->screeningService->getByDate($date)
        );
    }

    public function create(): void
    {
        $this->success(
            $this->screeningService->create($this->getRequestData()),
            201
        );
    }

    public function update(int $id): void
    {
        $this->success(
            $this->screeningService->update(
                $id,
                $this->getRequestData()
            )
        );
    }

    public function delete(int $id): void
    {
        $this->success($this->screeningService->delete($id));
    }
}
