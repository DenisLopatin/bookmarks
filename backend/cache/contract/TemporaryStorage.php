<?php

namespace Cache\contract;

interface TemporaryStorage
{
    public function setStorageTime(int $time): bool;
}
