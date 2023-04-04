<?php

namespace Cache;
use Cache\contract\TemporaryStorage;
use interfaces\Storage;

class Cache implements Storage, TemporaryStorage
{
    protected int $storageTime = 3600;
    public final function set(string $key, mixed $value): bool
    {
        return true;
    }

    public final function get(string $key): bool
    {
        return true;
    }

    public final function remove(string $key): bool
    {
        return true;
    }

    public final function setStorageTime(int $time): bool
    {
        $this->storageTime = $time;
        return true;
    }
}
