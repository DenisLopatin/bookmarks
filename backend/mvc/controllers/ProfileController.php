<?php

namespace Controllers;

class ProfileController extends Controller
{
    public final function index(string $page, array $meta, array $scripts): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'GET') {
            if (!$this->model->isUserEmailVerified()) {
                redirect();
            }
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->model->applyChanges($_POST);
        }

        $this->view->render($page, $meta, $scripts);
    }
}
