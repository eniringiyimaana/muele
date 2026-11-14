<?php

declare(strict_types=1);

namespace App\Core;

/**
 * Model
 *
 * Base model providing CRUD operations via the Database (PDO) wrapper.
 * Subclasses define the table name and fillable columns.
 */
abstract class Model
{
    /** @var string The table name */
    protected string $table = '';

    /** @var string The primary key column */
    protected string $primaryKey = 'id';

    /** @var array<int,string> Columns that can be mass-assigned */
    protected array $fillable = [];

    /** @var array<int,string> Columns that are timestamps (auto-managed) */
    protected array $timestamps = ['created_at', 'updated_at'];

    /**
     * Find a record by primary key.
     *
     * @return array<string,mixed>|null
     */
    public function find(int $id): ?array
    {
        return Database::fetch(
            "SELECT * FROM {$this->table} WHERE {$this->primaryKey} = :id LIMIT 1",
            [':id' => $id]
        );
    }

    /**
     * Get all records.
     *
     * @return array<int,array<string,mixed>>
     */
    public function all(): array
    {
        return Database::fetchAll("SELECT * FROM {$this->table} ORDER BY {$this->primaryKey} DESC");
    }

    /**
     * Create a new record from an array of data.
     *
     * @param array<string,mixed> $data
     */
    public function create(array $data): string
    {
        // Filter to fillable columns
        $data = $this->filterFillable($data);

        // Add timestamps
        if (in_array('created_at', $this->timestamps, true)) {
            $data['created_at'] = date('Y-m-d H:i:s');
        }
        if (in_array('updated_at', $this->timestamps, true)) {
            $data['updated_at'] = date('Y-m-d H:i:s');
        }

        return Database::insert($this->table, $data);
    }

    /**
     * Update a record by primary key.
     *
     * @param int $id
     * @param array<string,mixed> $data
     */
    public function update(int $id, array $data): int
    {
        $data = $this->filterFillable($data);

        if (in_array('updated_at', $this->timestamps, true)) {
            $data['updated_at'] = date('Y-m-d H:i:s');
        }

        return Database::update(
            $this->table,
            $data,
            "{$this->primaryKey} = :id",
            [':id' => $id]
        );
    }

    /**
     * Delete a record by primary key.
     */
    public function delete(int $id): int
    {
        return Database::delete($this->table, "{$this->primaryKey} = :id", [':id' => $id]);
    }

    /**
     * Count all records.
     */
    public function count(): int
    {
        return (int)Database::fetchColumn("SELECT COUNT(*) FROM {$this->table}");
    }

    /**
     * Find records matching a WHERE clause.
     *
     * @param string $where
     * @param array<string,mixed> $params
     * @return array<int,array<string,mixed>>
     */
    public function where(string $where, array $params = []): array
    {
        return Database::fetchAll("SELECT * FROM {$this->table} WHERE {$where}", $params);
    }

    /**
     * Find the first record matching a WHERE clause.
     *
     * @param string $where
     * @param array<string,mixed> $params
     * @return array<string,mixed>|null
     */
    public function firstWhere(string $where, array $params = []): ?array
    {
        return Database::fetch("SELECT * FROM {$this->table} WHERE {$where} LIMIT 1", $params);
    }

    /**
     * Paginate records.
     *
     * @param int $page
     * @param int $perPage
     * @param string $where
     * @param array<string,mixed> $params
     * @return array{data:array<int,array<string,mixed>>,total:int,page:int,per_page:int,last_page:int}
     */
    public function paginate(int $page = 1, int $perPage = 15, string $where = '1=1', array $params = []): array
    {
        $page = max(1, $page);
        $offset = ($page - 1) * $perPage;

        $total = (int)Database::fetchColumn(
            "SELECT COUNT(*) FROM {$this->table} WHERE {$where}",
            $params
        );

        $data = Database::fetchAll(
            "SELECT * FROM {$this->table} WHERE {$where} ORDER BY {$this->primaryKey} DESC LIMIT {$perPage} OFFSET {$offset}",
            $params
        );

        return [
            'data' => $data,
            'total' => $total,
            'page' => $page,
            'per_page' => $perPage,
            'last_page' => (int)ceil($total / $perPage),
        ];
    }

    /**
     * Filter an array to only fillable columns.
     *
     * @param array<string,mixed> $data
     * @return array<string,mixed>
     */
    protected function filterFillable(array $data): array
    {
        if (count($this->fillable) === 0) {
            return $data;
        }

        $filtered = [];
        foreach ($this->fillable as $column) {
            if (array_key_exists($column, $data)) {
                $filtered[$column] = $data[$column];
            }
        }
        return $filtered;
    }

    /**
     * Get the table name.
     */
    public function getTable(): string
    {
        return $this->table;
    }
}