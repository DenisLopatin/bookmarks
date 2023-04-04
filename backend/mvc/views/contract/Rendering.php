<?php

namespace Views\contract;

interface Rendering
{
    public function render(string $page, array $meta, array $scripts): void;
}
