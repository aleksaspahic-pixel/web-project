<?php

class BaseController
{
    protected function getRequestData(): array
    {
        $data = Flight::request()->data->getData();

        return is_array($data) ? $data : [];
    }

    protected function success(
        mixed $data,
        int $status = 200
    ): void {
        Flight::json([
            'success' => true,
            'data' => $data
        ], $status);
    }

    protected function error(
        string $message,
        int $status = 400
    ): void {
        Flight::json([
            'success' => false,
            'message' => $message
        ], $status);
    }
}
