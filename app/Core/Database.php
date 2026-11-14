<?php

declare(strict_types=1);

namespace App\Core;

use App\Config\Config;
use PDO;
use PDOException;
use RuntimeException;

/**
 * Database
 *
 * Singleton PDO wrapper providing prepared-statement query helpers.
 */
class Database
{
    private static ?PDO $instance = null;

    /**
     * Get the singleton PDO instance.
     */
    public static function connection(): PDO
    {
        if (self::$instance instanceof PDO) {
            return self::$instance;
        }

        $host = Config::get('DB_HOST', '127.0.0.1');
        $port = Config::get('DB_PORT', '3306');
        $database = Config::get('DB_DATABASE', 'muele_lms');
        $username = Config::get('DB_USERNAME', 'root');
        $password = Config::get('DB_PASSWORD', '');
        $charset = 'utf8mb4';

        $dsn = "mysql:host={$host};port={$port};dbname={$database};charset={$charset}";

        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
            PDO::ATTR_PERSISTENT => false,
        ];

        try {
            self::$instance = new PDO($dsn, $username, $password, $options);
        } catch (PDOException $e) {
            throw new RuntimeException('Database connection failed: ' . $e->getMessage(), (int)$e->getCode(), $e);
        }

        return self::$instance;
    }

    /**
     * Execute a prepared query and return a PDOStatement.
     *
     * @param string $sql
     * @param array<int,mixed> $params
     */
    public static function query(string $sql, array $params = []): \PDOStatement
    {
        $stmt = self::connection()->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }

    /**
     * Fetch a single row.
     *
     * @param string $sql
     * @param array<int,mixed> $params
     * @return array<string,mixed>|null
     */
    public static function fetch(string $sql, array $params = []): ?array
    {
        $stmt = self::query($sql, $params);
        $row = $stmt->fetch();
        return $row === false ? null : $row;
    }

    /**
     * Fetch all rows.
     *
     * @param string $sql
     * @param array<int,mixed> $params
     * @return array<int,array<string,mixed>>
     */
    public static function fetchAll(string $sql, array $params = []): array
    {
        $stmt = self::query($sql, $params);
        return $stmt->fetchAll();
    }

    /**
     * Fetch a single column value.
     *
     * @param string $sql
     * @param array<int,mixed> $params
     */
    public static function fetchColumn(string $sql, array $params = []): mixed
    {
        $stmt = self::query($sql, $params);
        return $stmt->fetchColumn();
    }

    /**
     * Insert a row and return the last insert ID.
     *
     * @param string $table
     * @param array<string,mixed> $data
     */
    public static function insert(string $table, array $data): string
    {
        $columns = array_keys($data);
        $placeholders = array_map(fn($col) => ":{$col}", $columns);

        $sql = "INSERT INTO {$table} (" . implode(', ', $columns) . ") VALUES (" . implode(', ', $placeholders) . ")";

        $params = [];
        foreach ($data as $col => $value) {
            $params[":{$col}"] = $value;
        }

        self::query($sql, $params);
        return self::connection()->lastInsertId();
    }

    /**
     * Update rows matching a WHERE clause.
     *
     * @param string $table
     * @param array<string,mixed> $data
     * @param string $where SQL WHERE clause (without "WHERE")
     * @param array<int,mixed> $whereParams
     * @return int Affected row count
     */
    public static function update(string $table, array $data, string $where, array $whereParams = []): int
    {
        $setParts = [];
        $params = [];
        foreach ($data as $col => $value) {
            $setParts[] = "{$col} = :set_{$col}";
            $params[":set_{$col}"] = $value;
        }

        $sql = "UPDATE {$table} SET " . implode(', ', $setParts) . " WHERE {$where}";

        foreach ($whereParams as $key => $value) {
            $params[$key] = $value;
        }

        $stmt = self::query($sql, $params);
        return $stmt->rowCount();
    }

    /**
     * Delete rows matching a WHERE clause.
     *
     * @param string $table
     * @param string $where SQL WHERE clause (without "WHERE")
     * @param array<int,mixed> $params
     * @return int Affected row count
     */
    public static function delete(string $table, string $where, array $params = []): int
    {
        $sql = "DELETE FROM {$table} WHERE {$where}";
        $stmt = self::query($sql, $params);
        return $stmt->rowCount();
    }

    /**
     * Begin a transaction.
     */
    public static function beginTransaction(): void
    {
        self::connection()->beginTransaction();
    }

    /**
     * Commit a transaction.
     */
    public static function commit(): void
    {
        self::connection()->commit();
    }

    /**
     * Roll back a transaction.
     */
    public static function rollBack(): void
    {
        self::connection()->rollBack();
    }

    /**
     * Check if inside a transaction.
     */
    public static function inTransaction(): bool
    {
        return self::connection()->inTransaction();
    }
}