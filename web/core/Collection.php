<?php

class Collection implements ArrayAccess, IteratorAggregate, Countable, JsonSerializable
{
    private array $items;

    public function __construct(array $items = [])
    {
        $this->items = array_values($items);
    }

    public function all(): array
    {
        return $this->items;
    }

    public function count(): int
    {
        return count($this->items);
    }

    public function isEmpty(): bool
    {
        return empty($this->items);
    }

    public function isNotEmpty(): bool
    {
        return !empty($this->items);
    }

    public function first()
    {
        return $this->items[0] ?? null;
    }

    public function sum($callback = null)
    {
        $total = 0;
        foreach ($this->items as $item) {
            if (is_callable($callback)) {
                $total += (float) $callback($item);
            } elseif (is_string($callback)) {
                if (is_array($item)) {
                    $total += (float) ($item[$callback] ?? 0);
                } elseif (is_object($item)) {
                    $total += (float) ($item->{$callback} ?? 0);
                }
            } else {
                $total += (float) $item;
            }
        }
        return $total;
    }

    public function map(callable $callback): self
    {
        return new self(array_map($callback, $this->items));
    }

    public function filter(?callable $callback = null): self
    {
        if ($callback === null) {
            return new self(array_values(array_filter($this->items)));
        }
        return new self(array_values(array_filter($this->items, $callback)));
    }

    public function where(string $key, $value): self
    {
        return $this->filter(function ($item) use ($key, $value) {
            $v = is_array($item) ? ($item[$key] ?? null) : ($item->{$key} ?? null);
            return $v == $value;
        });
    }

    public function shuffle(): self
    {
        $copy = $this->items;
        shuffle($copy);
        return new self($copy);
    }

    public function sortBy($key, bool $descending = false): self
    {
        $copy = $this->items;
        usort($copy, function ($a, $b) use ($key, $descending) {
            $va = is_callable($key) ? $key($a) : (is_array($a) ? ($a[$key] ?? null) : ($a->{$key} ?? null));
            $vb = is_callable($key) ? $key($b) : (is_array($b) ? ($b[$key] ?? null) : ($b->{$key} ?? null));
            $cmp = $va <=> $vb;
            return $descending ? -$cmp : $cmp;
        });
        return new self($copy);
    }

    public function sortByDesc($key): self
    {
        return $this->sortBy($key, true);
    }

    public function reverse(): self
    {
        return new self(array_reverse($this->items));
    }

    public function values(): self
    {
        return new self(array_values($this->items));
    }

    public function pluck(string $key): self
    {
        return $this->map(fn($item) => is_array($item) ? ($item[$key] ?? null) : ($item->{$key} ?? null));
    }

    public function contains($key, $value = null): bool
    {
        foreach ($this->items as $item) {
            if (func_num_args() === 1) {
                if (is_callable($key) ? $key($item) : ($item == $key)) return true;
            } else {
                $v = is_array($item) ? ($item[$key] ?? null) : ($item->{$key} ?? null);
                if ($v == $value) return true;
            }
        }
        return false;
    }

    public function toArray(): array
    {
        return array_map(function ($item) {
            if (is_object($item) && method_exists($item, 'toArray')) {
                return $item->toArray();
            }
            return $item;
        }, $this->items);
    }

    public function getIterator(): Traversable
    {
        return new ArrayIterator($this->items);
    }

    public function offsetExists($offset): bool
    {
        return isset($this->items[$offset]);
    }

    public function offsetGet($offset): mixed
    {
        return $this->items[$offset] ?? null;
    }

    public function offsetSet($offset, $value): void
    {
        if ($offset === null) {
            $this->items[] = $value;
        } else {
            $this->items[$offset] = $value;
        }
    }

    public function offsetUnset($offset): void
    {
        unset($this->items[$offset]);
    }

    public function jsonSerialize(): mixed
    {
        return $this->items;
    }
}
