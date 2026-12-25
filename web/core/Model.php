<?php

class QueryBuilder
{
    private string $modelClass;
    private string $table;
    private array $wheres = [];
    private array $params = [];
    private array $orders = [];
    private ?int $limit = null;

    public function __construct(string $modelClass)
    {
        $this->modelClass = $modelClass;
        $this->table = $modelClass::getTable();
    }

    public function where($column, $operator = null, $value = null): self
    {
        if (is_array($column)) {
            foreach ($column as $k => $v) {
                $this->where($k, '=', $v);
            }
            return $this;
        }
        if (func_num_args() === 2) {
            $value = $operator;
            $operator = '=';
        }
        if ($value === null && ($operator === '=' || $operator === 'IS')) {
            $this->wheres[] = "`{$column}` IS NULL";
        } elseif ($value === null && ($operator === '!=' || $operator === '<>' || $operator === 'IS NOT')) {
            $this->wheres[] = "`{$column}` IS NOT NULL";
        } else {
            $this->wheres[] = "`{$column}` {$operator} ?";
            $this->params[] = $value;
        }
        return $this;
    }

    public function whereIn(string $column, array $values): self
    {
        if (empty($values)) {
            $this->wheres[] = '1 = 0';
            return $this;
        }
        $placeholders = implode(', ', array_fill(0, count($values), '?'));
        $this->wheres[] = "`{$column}` IN ({$placeholders})";
        foreach ($values as $v) {
            $this->params[] = $v;
        }
        return $this;
    }

    public function whereNull(string $column): self
    {
        $this->wheres[] = "`{$column}` IS NULL";
        return $this;
    }

    public function whereNotNull(string $column): self
    {
        $this->wheres[] = "`{$column}` IS NOT NULL";
        return $this;
    }

    public function orderBy(string $column, string $direction = 'asc'): self
    {
        $dir = strtolower($direction) === 'desc' ? 'DESC' : 'ASC';
        $this->orders[] = "`{$column}` {$dir}";
        return $this;
    }

    public function with($relations): self
    {
        // Relations are automatically lazy-loaded & cached on Model instances
        return $this;
    }

    public function limit(int $limit): self
    {
        $this->limit = $limit;
        return $this;
    }

    private function buildWhereSql(): string
    {
        if (empty($this->wheres)) {
            return '';
        }
        return ' WHERE ' . implode(' AND ', $this->wheres);
    }

    private function buildSelectSql(): string
    {
        $sql = "SELECT * FROM `{$this->table}`" . $this->buildWhereSql();
        if (!empty($this->orders)) {
            $sql .= ' ORDER BY ' . implode(', ', $this->orders);
        }
        if ($this->limit !== null) {
            $sql .= ' LIMIT ' . $this->limit;
        }
        return $sql;
    }

    public function get(): Collection
    {
        $rows = Database::fetchAll($this->buildSelectSql(), $this->params);
        $cls = $this->modelClass;
        $models = array_map(fn($r) => new $cls($r), $rows);
        return new Collection($models);
    }

    public function first(): ?Model
    {
        $this->limit(1);
        $row = Database::fetchOne($this->buildSelectSql(), $this->params);
        if (!$row) {
            return null;
        }
        $cls = $this->modelClass;
        return new $cls($row);
    }

    public function firstOrFail(): Model
    {
        $res = $this->first();
        if (!$res) {
            abort(404);
        }
        return $res;
    }

    public function exists(): bool
    {
        $sql = "SELECT 1 FROM `{$this->table}`" . $this->buildWhereSql() . ' LIMIT 1';
        return Database::fetchOne($sql, $this->params) !== null;
    }

    public function count(): int
    {
        $sql = "SELECT COUNT(*) AS cnt FROM `{$this->table}`" . $this->buildWhereSql();
        $row = Database::fetchOne($sql, $this->params);
        return (int) ($row['cnt'] ?? 0);
    }

    public function update(array $data): int
    {
        if (empty($data)) {
            return 0;
        }
        $cls = $this->modelClass;
        if ($cls::$timestamps && !array_key_exists('updated_at', $data)) {
            $data['updated_at'] = date('Y-m-d H:i:s');
        }
        $sets = [];
        $params = [];
        foreach ($data as $k => $v) {
            $sets[] = "`{$k}` = ?";
            $params[] = $v;
        }
        $sql = "UPDATE `{$this->table}` SET " . implode(', ', $sets) . $this->buildWhereSql();
        $stmt = Database::query($sql, array_merge($params, $this->params));
        return $stmt->rowCount();
    }

    public function delete(): int
    {
        $sql = "DELETE FROM `{$this->table}`" . $this->buildWhereSql();
        return Database::query($sql, $this->params)->rowCount();
    }
}

abstract class Model implements JsonSerializable
{
    public static string $table = '';
    public static bool $timestamps = true;
    public static string $routeKey = 'id';
    public static array $defaults = [];

    protected array $attributes = [];
    protected array $relations = [];
    /** @var array<string, array<string, Model|null>> Per-request lookup cache to avoid repeated N+1 belongsTo queries */
    private static array $lookupCache = [];

    public function __construct(array $attributes = [])
    {
        $this->attributes = $attributes;
    }

    public static function clearCache(): void
    {
        self::$lookupCache = [];
    }

    public function setRelation(string $key, $value): void
    {
        $this->relations[$key] = $value;
    }

    /**
     * Eager-load a belongsTo or hasMany relation onto a Collection of models in 1 SQL query.
     */
    public static function preloadRelation(
        Collection $models,
        string $relationName,
        string $relatedClass,
        string $localKey,
        string $foreignKey = 'id',
        bool $isMany = false,
        array $extraWhere = []
    ): Collection {
        if ($models->isEmpty()) {
            return new Collection([]);
        }
        $keys = [];
        foreach ($models as $m) {
            $val = $m->attributes[$localKey] ?? null;
            if ($val !== null && $val !== '') {
                $keys[(string) $val] = $val;
            }
        }
        if (empty($keys)) {
            foreach ($models as $m) {
                $m->setRelation($relationName, $isMany ? new Collection([]) : null);
            }
            return new Collection([]);
        }

        $q = $relatedClass::whereIn($foreignKey, array_values($keys));
        foreach ($extraWhere as $col => $val) {
            $q->where($col, $val);
        }
        $related = $q->get();

        if ($isMany) {
            $grouped = [];
            foreach ($related as $r) {
                $rk = (string) ($r->attributes[$foreignKey] ?? '');
                $grouped[$rk][] = $r;
            }
            foreach ($models as $m) {
                $lk = (string) ($m->attributes[$localKey] ?? '');
                $m->setRelation($relationName, new Collection($grouped[$lk] ?? []));
            }
        } else {
            $mapped = [];
            foreach ($related as $r) {
                $rk = (string) ($r->attributes[$foreignKey] ?? '');
                $mapped[$rk] = $r;
                self::$lookupCache[$relatedClass . ':' . $foreignKey][$rk] = $r;
            }
            foreach ($models as $m) {
                $lk = (string) ($m->attributes[$localKey] ?? '');
                $m->setRelation($relationName, $mapped[$lk] ?? null);
            }
        }
        return $related;
    }

    public static function getTable(): string
    {
        return static::$table;
    }

    public static function query(): QueryBuilder
    {
        return new QueryBuilder(static::class);
    }

    public static function all(): Collection
    {
        return static::query()->get();
    }

    public static function find($id): ?static
    {
        /** @var static|null */
        return static::query()->where('id', $id)->first();
    }

    public static function first(): ?static
    {
        /** @var static|null */
        return static::query()->first();
    }

    public static function firstWhere(string $column, $value): ?static
    {
        /** @var static|null */
        return static::query()->where($column, $value)->first();
    }

    public static function where($column, $operator = null, $value = null): QueryBuilder
    {
        $q = static::query();
        if (func_num_args() === 1) {
            return $q->where($column);
        } elseif (func_num_args() === 2) {
            return $q->where($column, $operator);
        }
        return $q->where($column, $operator, $value);
    }

    public static function whereIn(string $column, array $values): QueryBuilder
    {
        return static::query()->whereIn($column, $values);
    }

    public static function with($relations): QueryBuilder
    {
        return static::query();
    }

    public static function create(array $data): static
    {
        $merged = array_merge(static::$defaults, $data);
        $now = date('Y-m-d H:i:s');
        if (static::$timestamps) {
            if (!isset($merged['created_at'])) $merged['created_at'] = $now;
            if (!isset($merged['updated_at'])) $merged['updated_at'] = $now;
        }
        $id = Database::insert(static::$table, $merged);
        $merged['id'] = $id;
        return new static($merged);
    }

    public static function insert(array $rows): bool
    {
        return Database::insertBatch(static::$table, $rows);
    }

    public static function destroy($id): int
    {
        if (is_array($id)) {
            return static::whereIn('id', $id)->delete();
        }
        return static::where('id', $id)->delete();
    }

    public static function resolveBinding($value, ?string $field = null): static
    {
        $col = $field ?: static::$routeKey;
        /** @var static */
        return static::where($col, $value)->firstOrFail();
    }

    protected function belongsTo(string $relatedClass, string $foreignKey, string $ownerKey = 'id'): ?Model
    {
        $fkVal = $this->attributes[$foreignKey] ?? null;
        if ($fkVal === null || $fkVal === '') {
            return null;
        }
        $bucket = $relatedClass . ':' . $ownerKey;
        $key = (string) $fkVal;
        if (array_key_exists($key, self::$lookupCache[$bucket] ?? [])) {
            return self::$lookupCache[$bucket][$key];
        }
        $found = $relatedClass::firstWhere($ownerKey, $fkVal);
        self::$lookupCache[$bucket][$key] = $found;
        return $found;
    }

    protected function hasMany(string $relatedClass, string $foreignKey, string $localKey = 'id', array $extra = []): Collection
    {
        $lkVal = $this->attributes[$localKey] ?? null;
        if ($lkVal === null) {
            return new Collection([]);
        }
        $q = $relatedClass::where($foreignKey, $lkVal);
        foreach ($extra as $col => $val) {
            $q->where($col, $val);
        }
        return $q->get();
    }

    public function __get(string $key)
    {
        if (array_key_exists($key, $this->attributes)) {
            $val = $this->attributes[$key];
            if (($key === 'created_at' || $key === 'updated_at') && $val !== null) {
                return new DateTimeHelper($val);
            }
            return $val;
        }
        if (array_key_exists($key, $this->relations)) {
            return $this->relations[$key];
        }
        if (method_exists($this, $key)) {
            $this->relations[$key] = $this->{$key}();
            return $this->relations[$key];
        }
        return null;
    }

    public function __set(string $key, $value): void
    {
        $this->attributes[$key] = $value;
    }

    public function __isset(string $key): bool
    {
        if (array_key_exists($key, $this->attributes)) {
            return $this->attributes[$key] !== null;
        }
        if (array_key_exists($key, $this->relations)) {
            return $this->relations[$key] !== null;
        }
        if (method_exists($this, $key)) {
            return $this->__get($key) !== null;
        }
        return false;
    }

    public function toArray(): array
    {
        return $this->attributes;
    }

    public function jsonSerialize(): mixed
    {
        return $this->attributes;
    }
}
