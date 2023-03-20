<?php

namespace Controllers;

class ProfileController extends Controller
{
    final public function index(string $page, array $meta, array $scripts): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'GET') {
            $this->model->isUserEmailVerified();
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->model->applyChanges($_POST);
        }

        $this->view->render($page, $meta, $scripts);
    }
}
