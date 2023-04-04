<?php

namespace upload\instances\contracts;

interface ImageBootstrapper
{
    public function setAttributes(string $name, $convertToFormat, $minWidth = 400, $minHeight = 400): bool;
}
