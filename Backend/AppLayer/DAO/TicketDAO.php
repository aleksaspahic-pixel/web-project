<?php

require_once __DIR__ . '/BaseDAO.php';

class TicketDAO extends BaseDAO
{
    public function __construct()
    {
        parent::__construct('Ticket', 'TicketID', [
            'TicketID', 'ScreeningsID', 'UsersID', 'Username',
            'Title', 'Price', 'Projection_Time', 'Row_Num', 'Seat_Num'
        ]);
    }

    public function inTransaction(): bool
    {
        return $this->connection->inTransaction();
    }

    public function getByUserId(int $userId): array
    {
        return $this->getByColumn('UsersID', $userId);
    }

    public function getByScreeningId(int $screeningId): array
    {
        return $this->getByColumn('ScreeningsID', $screeningId);
    }

    public function getByUsername(string $username): array
    {
        return $this->getByColumn('Username', $username);
    }

    // All operations in this callback commit together, or are rolled back.
    public function transaction(callable $operation): bool
    {
        if (!$this->connection->beginTransaction()) {
            throw new RuntimeException('Could not start ticket transaction.');
        }

        try {
            $result = $operation();
            if ($result !== true) {
                throw new RuntimeException('Ticket purchase failed.');
            }

            if (!$this->connection->commit()) {
                throw new RuntimeException('Could not commit ticket purchase.');
            }
            return true;
        } catch (Throwable $exception) {
            if ($this->connection->inTransaction()) {
                $this->connection->rollBack();
            }
            throw $exception;
        }
    }
}
