<?php

class RoleMiddleware
{
    private array $allowedTypes;
    private array $allowedJobTitles;

    public function __construct(
        array $allowedTypes = [],
        array $allowedJobTitles = []
    ) {
        $this->allowedTypes = $allowedTypes;
        $this->allowedJobTitles = $allowedJobTitles;
    }

    public function before(): void
    {
        $currentUser = Flight::get('currentUser');

        if (!$currentUser) {
            $this->reject(401, 'Authentication required.');
        }

        $accountType = null;

        if (isset($currentUser->user_id)) {
            $accountType = 'user';
        } elseif (isset($currentUser->staff_id)) {
            $accountType = 'staff';
        }

        if ($accountType === null) {
            $this->reject(403, 'Invalid account type.');
        }

        if (
            !empty($this->allowedTypes) &&
            !in_array($accountType, $this->allowedTypes, true)
        ) {
            $this->reject(403, 'Access denied.');
        }

        if (!empty($this->allowedJobTitles)) {
            $jobTitle = $currentUser->job_title ?? '';

            if (
                $accountType !== 'staff' ||
                !in_array($jobTitle, $this->allowedJobTitles, true)
            ) {
                $this->reject(403, 'Insufficient permissions.');
            }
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

    public function after(): void
    {
        // Nothing required.
    }
}