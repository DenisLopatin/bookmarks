<?php

namespace Controllers;

final class LoginController extends Controller
{
    final public function index(string $page, array $meta, array $scripts): void
    {
        if ($_SERVER['REQUEST_METHOD'] == 'GET') {
            $this->model->isUserAuth();
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->model->loginUser($_POST);
        }

        $this->view->render($page, $meta, $scripts);
    }
}
