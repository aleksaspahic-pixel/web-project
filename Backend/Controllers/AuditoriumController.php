<?php

require_once __DIR__ . '/BaseController.php';
require_once __DIR__ . '/../AppLayer/Services/AuditoriumService.php';

class AuditoriumController extends BaseController
{
    private AuditoriumService $auditoriumService;

    public function __construct()
    {
        $this->auditoriumService = new AuditoriumService();
    }

    public function getAll(): void
    {
        $this->success($this->auditoriumService->getAll());
    }

    public function getById(int $id): void
    {
        $this->success($this->auditoriumService->getById($id));
    }

    public function getByCinemaId(int $cinemaId): void
    {
        $this->success(
            $this->auditoriumService->getByCinemaId($cinemaId)
        );
    }

    public function create(): void
    {
        $this->success(
            $this->auditoriumService->create($this->getRequestData()),
            201
        );
    }

    public function update(int $id): void
    {
        $this->success(
            $this->auditoriumService->update(
                $id,
                $this->getRequestData()
            )
        );
    }

    public function delete(int $id): void
    {
        $this->success($this->auditoriumService->delete($id));
    }
}
