<?php

class Database
{
    private static ?PDO $pdo = null;
    public static int $queryCount = 0;

    public static function pdo(): PDO
    {
        if (self::$pdo === null) {
            $cfg = config('db');
            $dsn = sprintf(
                'mysql:host=%s;port=%s;dbname=%s;charset=%s',
                $cfg['host'],
                $cfg['port'],
                $cfg['database'],
                $cfg['charset'] ?? 'utf8mb4'
            );
            self::$pdo = new PDO($dsn, $cfg['username'], $cfg['password'], [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
                PDO::ATTR_TIMEOUT => 5,
            ]);
        }
        return self::$pdo;
    }

    public static function query(string $sql, array $params = []): PDOStatement
    {
        self::$queryCount++;
        $stmt = self::pdo()->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }

    public static function fetchAll(string $sql, array $params = []): array
    {
        return self::query($sql, $params)->fetchAll();
    }

    public static function fetchOne(string $sql, array $params = []): ?array
    {
        $row = self::query($sql, $params)->fetch();
        return $row === false ? null : $row;
    }

    public static function insert(string $table, array $data): int
    {
        if (empty($data)) {
            return 0;
        }
        $cols = array_keys($data);
        $placeholders = implode(', ', array_fill(0, count($cols), '?'));
        $colSql = implode(', ', array_map(fn($c) => "`$c`", $cols));
        $sql = "INSERT INTO `{$table}` ({$colSql}) VALUES ({$placeholders})";
        self::query($sql, array_values($data));
        return (int) self::pdo()->lastInsertId();
    }

    public static function insertBatch(string $table, array $rows): bool
    {
        if (empty($rows)) {
            return true;
        }
        // Handle single associative array passed to insert()
        if (!isset($rows[0]) || !is_array($rows[0])) {
            self::insert($table, $rows);
            return true;
        }
        $cols = array_keys($rows[0]);
        $colSql = implode(', ', array_map(fn($c) => "`$c`", $cols));
        $rowPlaceholder = '(' . implode(', ', array_fill(0, count($cols), '?')) . ')';
        $allPlaceholders = implode(', ', array_fill(0, count($rows), $rowPlaceholder));
        $params = [];
        foreach ($rows as $row) {
            foreach ($cols as $c) {
                $params[] = $row[$c] ?? null;
            }
        }
        $sql = "INSERT INTO `{$table}` ({$colSql}) VALUES {$allPlaceholders}";
        self::query($sql, $params);
        return true;
    }

    public static function insertIgnoreBatch(string $table, array $rows): bool
    {
        if (empty($rows)) {
            return true;
        }
        if (!isset($rows[0]) || !is_array($rows[0])) {
            $rows = [$rows];
        }
        $cols = array_keys($rows[0]);
        $colSql = implode(', ', array_map(fn($c) => "`$c`", $cols));
        $rowPlaceholder = '(' . implode(', ', array_fill(0, count($cols), '?')) . ')';
        $allPlaceholders = implode(', ', array_fill(0, count($rows), $rowPlaceholder));
        $params = [];
        foreach ($rows as $row) {
            foreach ($cols as $c) {
                $params[] = $row[$c] ?? null;
            }
        }
        $sql = "INSERT IGNORE INTO `{$table}` ({$colSql}) VALUES {$allPlaceholders}";
        self::query($sql, $params);
        return true;
    }

    public static function transaction(callable $callback)
    {
        $pdo = self::pdo();
        $started = !$pdo->inTransaction();
        if ($started) {
            $pdo->beginTransaction();
        }
        try {
            $result = $callback($pdo);
            if ($started) {
                $pdo->commit();
            }
            return $result;
        } catch (Throwable $e) {
            if ($started && $pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $e;
        }
    }
}
