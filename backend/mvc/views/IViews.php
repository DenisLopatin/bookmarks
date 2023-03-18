<?php

namespace Views;

interface IViews
{
    public function render(string $page, array $meta, array $scripts): void;
}
