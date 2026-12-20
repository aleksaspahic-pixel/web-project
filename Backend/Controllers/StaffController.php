<?php

require_once __DIR__ . '/BaseController.php';
require_once __DIR__ . '/../AppLayer/Services/StaffService.php';

class StaffController extends BaseController
{
    private StaffService $staffService;

    public function __construct()
    {
        $this->staffService = new StaffService();
    }

    public function getAll(): void
    {
        $this->success($this->staffService->getAll());
    }

    public function getById(int $id): void
    {
        $this->success($this->staffService->getById($id));
    }

    public function getByCinemaId(int $cinemaId): void
    {
        $this->success(
            $this->staffService->getByCinemaId($cinemaId)
        );
    }

    public function create(): void
    {
        $this->success(
            $this->staffService->create($this->getRequestData()),
            201
        );
    }

    public function update(int $id): void
    {
        $this->success(
            $this->staffService->update(
                $id,
                $this->getRequestData()
            )
        );
    }

    public function updatePassword(int $id): void
    {
        $data = $this->getRequestData();

        $result = $this->staffService->updatePassword(
            $id,
            $data['NewPassword'] ?? ''
        );

        $this->success($result);
    }

    public function delete(int $id): void
    {
        $this->success($this->staffService->delete($id));
    }
}
