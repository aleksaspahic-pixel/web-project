<?php

class OwnershipMiddleware
{
    public function before(
        int $userId,
        bool $allowManager = false
    ): void {
        $currentUser = Flight::get('currentUser');

        if (!$currentUser) {
            $this->reject(401, 'Authentication required.');
        }

        if (
            $allowManager &&
            isset($currentUser->staff_id) &&
            ($currentUser->job_title ?? '') === 'Manager'
        ) {
            return;
        }

        if (
            !isset($currentUser->user_id) ||
            (int)$currentUser->user_id !== $userId
        ) {
            $this->reject(
                403,
                'You cannot access another user account.'
            );
        }
    }

    private function reject(
        int $status,
        string $message
    ): never {
        http_response_code($status);

        header('Content-Type: application/json');

        echo json_encode([
            'success' => false,
            'message' => $message
        ]);

        exit;
    }
}