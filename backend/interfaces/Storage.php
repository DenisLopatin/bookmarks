<?php

namespace interfaces;

interface Storage
{
    public function set(string $key, mixed $value): bool;
    public function get(string $key): mixed;
    public function remove(string $key): bool;
}
