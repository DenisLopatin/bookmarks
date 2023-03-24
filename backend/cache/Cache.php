<?php

namespace Cache;

class Cache implements ICache
{
    final public function set(string $key, mixed $data, int $minutes): bool
    {
        return true;
    }

    final public function get(string $key): bool
    {
        return true;
    }

    final public function remove(string $key): bool
    {
        return true;
    }
}
