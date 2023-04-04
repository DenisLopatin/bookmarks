<?php

namespace Controllers;

final class MainController extends Controller
{
    public final function index(string $page, array $meta, array $scripts): void
    {
        $this->view->render($page, $meta, $scripts);
    }
}
