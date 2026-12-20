<?php

require_once __DIR__ . '/../../config/Config.php';

class BaseDAO
{
    protected PDO $connection;

    protected string $table;
    protected string $primaryKey;

    protected array $allowedColumns;

    public function __construct(string $table, string $primaryKey, array $allowedColumns) {
    
        $this->table = $table;
        $this->primaryKey = $primaryKey;
        $this->allowedColumns = $allowedColumns;

        static $sharedConnection = null;

        if ($sharedConnection === null) {
            $dsn = "mysql:host=" . Config::DB_HOST .
                   ";dbname=" . Config::DB_NAME .
                   ";charset=utf8mb4";

            $sharedConnection = new PDO(
                $dsn,
                Config::DB_USER,
                Config::DB_PASS,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false
                ]
            );
        }

        $this->connection = $sharedConnection;
    }

    private function validateColumns(array $data): void
    {
        foreach (array_keys($data) as $column) {
            if (!in_array($column, $this->allowedColumns, true)) {
                throw new InvalidArgumentException(
                    "Invalid column: " . $column
                );
            }
        }
    }

    public function insert(array $data): bool
    {
        if (empty($data)) {
            throw new InvalidArgumentException(
                "Insert data cannot be empty."
            );
        }

        $this->validateColumns($data);

        $columns = array_keys($data);

        $columnNames = implode(
            ', ',
            array_map(fn($column) => "`$column`", $columns)
        );

        $placeholders = implode(
            ', ',
            array_map(fn($column) => ":$column", $columns)
        );

        $sql = "INSERT INTO `{$this->table}` 
                ($columnNames) 
                VALUES ($placeholders)";

        $stmt = $this->connection->prepare($sql);

        foreach ($data as $column => $value) {
            $stmt->bindValue(":$column", $value);
        }

        return $stmt->execute();
    }

    public function update(int $id, array $data): bool
    {
        if (empty($data)) {
            throw new InvalidArgumentException(
                "Update data cannot be empty."
            );
        }

        $this->validateColumns($data);

        if (array_key_exists($this->primaryKey, $data)) {
            throw new InvalidArgumentException(
                "Primary key cannot be updated."
            );
        }

        $setParts = [];

        foreach (array_keys($data) as $column) {
            $setParts[] = "`$column` = :$column";
        }

        $setClause = implode(', ', $setParts);

        $sql = "UPDATE `{$this->table}`
                SET $setClause
                WHERE `{$this->primaryKey}` = :primary_id";

        $stmt = $this->connection->prepare($sql);

        foreach ($data as $column => $value) {
            $stmt->bindValue(":$column", $value);
        }

        $stmt->bindValue(':primary_id', $id, PDO::PARAM_INT);

        return $stmt->execute();
    }

    public function delete(int $id): bool
    {
        $sql = "DELETE FROM `{$this->table}`
                WHERE `{$this->primaryKey}` = :id";

        $stmt = $this->connection->prepare($sql);

        $stmt->bindValue(':id', $id, PDO::PARAM_INT);

        return $stmt->execute();
    }

    public function getAll(): array
    {
        $sql = "SELECT * FROM `{$this->table}`";

        $stmt = $this->connection->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    public function getById(int $id): array|false
    {
        $sql = "SELECT * FROM `{$this->table}`
                WHERE `{$this->primaryKey}` = :id";

        $stmt = $this->connection->prepare($sql);

        $stmt->bindValue(':id', $id, PDO::PARAM_INT);

        $stmt->execute();

        return $stmt->fetch();
    }

public function getByColumn(string $column, mixed $value): array
{
    if (!in_array($column, $this->allowedColumns, true)) {
        throw new InvalidArgumentException("Invalid column: " . $column);
    }

    $sql = "SELECT * FROM `{$this->table}`
            WHERE `{$column}` = :value";

    $stmt = $this->connection->prepare($sql);
    $stmt->bindValue(':value', $value);
    $stmt->execute();

    return $stmt->fetchAll();
}

}
