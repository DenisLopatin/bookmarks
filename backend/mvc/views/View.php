<?php

namespace Views;

final class View
{
    public function render(string $page, array $meta, array $scripts): void
    {
        require_once TEMPLATE . 'content.php';
    }
}
