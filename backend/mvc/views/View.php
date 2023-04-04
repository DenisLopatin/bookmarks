<?php

namespace Views;

use Views\contract\Rendering;

final class View implements Rendering
{
    public final function render(string $page, array $meta, array $scripts): void
    {
        require_once TEMPLATES . 'site/content.php';
    }
}
