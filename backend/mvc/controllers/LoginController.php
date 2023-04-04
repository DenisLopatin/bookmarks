<?php

namespace Controllers;

final class LoginController extends Controller
{
    public final function index(string $page, array $meta, array $scripts): void
    {
        if ($_SERVER['REQUEST_METHOD'] == 'GET') {
            if ($this->model->isUserAuth()) {
                redirect();
            }
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->model->loginUser($_POST);
        }

        $this->view->render($page, $meta, $scripts);
    }
}
