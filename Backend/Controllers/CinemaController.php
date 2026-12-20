<?php

require_once __DIR__ . '/BaseController.php';
require_once __DIR__ . '/../AppLayer/Services/CinemaService.php';

class CinemaController extends BaseController
{
    private CinemaService $cinemaService;

    public function __construct()
    {
        $this->cinemaService = new CinemaService();
    }

    public function getAll(): void
    {
        $this->success($this->cinemaService->getAll());
    }

    public function getById(int $id): void
    {
        $this->success($this->cinemaService->getById($id));
    }

    public function getByCity(): void
    {
        $city = Flight::request()->query['city'] ?? '';

        $this->success($this->cinemaService->getByCity($city));
    }

    public function create(): void
    {
        $this->success(
            $this->cinemaService->create($this->getRequestData()),
            201
        );
    }

    public function update(int $id): void
    {
        $this->success(
            $this->cinemaService->update(
                $id,
                $this->getRequestData()
            )
        );
    }

    public function delete(int $id): void
    {
        $this->success($this->cinemaService->delete($id));
    }
}
