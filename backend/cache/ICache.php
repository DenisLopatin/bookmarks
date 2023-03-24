<?php

namespace Cache;

interface ICache
{
    public function set(string $key, mixed $data, int $minutes): bool;
    public function get(string $key): bool;
    public function remove(string $key): bool;
}
