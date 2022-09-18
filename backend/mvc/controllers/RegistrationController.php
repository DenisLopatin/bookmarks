<?php

namespace Controllers;

class RegistrationController extends Controller
{
    public function index(string $page, array $meta, array $scripts): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        }

        $this->view->render($page, $meta, $scripts);
    }
}
