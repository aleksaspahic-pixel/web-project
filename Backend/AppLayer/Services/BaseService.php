<?php

class BaseService
{
    protected function validateRequiredFields(
        array $data,
        array $requiredFields
    ): void {
        foreach ($requiredFields as $field) {
            if (
                !array_key_exists($field, $data) ||
                $data[$field] === null ||
                $data[$field] === ''
            ) {
                throw new InvalidArgumentException(
                    "Missing required field: " . $field
                );
            }
        }
    }

    protected function filterFields(
        array $data,
        array $allowedFields
    ): array {
        return array_intersect_key(
            $data,
            array_flip($allowedFields)
        );
    }

    protected function validateEmail(string $email): void
    {
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new InvalidArgumentException(
                "Invalid email address."
            );
        }
    }

    protected function validateId(int $id): void
    {
        if ($id <= 0) {
            throw new InvalidArgumentException(
                "ID must be greater than zero."
            );
        }
    }
}
