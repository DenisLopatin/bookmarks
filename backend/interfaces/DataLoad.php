<?php

namespace interfaces;

interface DataLoad
{
    public function uploadTo(string $dirname): bool;
}
