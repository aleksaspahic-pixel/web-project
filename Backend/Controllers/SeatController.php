<?php

require_once __DIR__ . '/BaseController.php';
require_once __DIR__ . '/../AppLayer/Services/SeatService.php';

class SeatController extends BaseController
{
    private SeatService $seatService;

    public function __construct()
    {
        $this->seatService = new SeatService();
    }

    public function getAll(): void
    {
        $this->success($this->seatService->getAll());
    }

    public function getById(int $id): void
    {
        $this->success($this->seatService->getById($id));
    }

    public function getByAuditoriumId(int $auditoriumId): void
    {
        $this->success(
            $this->seatService->getByAuditoriumId($auditoriumId)
        );
    }

    public function getPremiumSeats(int $auditoriumId): void
    {
        $this->success(
            $this->seatService->getPremiumSeats($auditoriumId)
        );
    }

    public function create(): void
    {
        $this->success(
            $this->seatService->create($this->getRequestData()),
            201
        );
    }

    public function update(int $id): void
    {
        $this->success(
            $this->seatService->update(
                $id,
                $this->getRequestData()
            )
        );
    }

    public function delete(int $id): void
    {
        $this->success($this->seatService->delete($id));
    }
}
