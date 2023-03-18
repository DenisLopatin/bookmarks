<?php

namespace Views;

final class View implements IViews
{
    final public function render(string $page, array $meta, array $scripts): void
    {
        require_once TEMPLATES . 'site/content.php';
    }
}
