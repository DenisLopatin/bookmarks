<?php

namespace Controllers;

final class RegistrationController extends Controller
{
    public final function index(string $page, array $meta, array $scripts): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'GET') {
            $this->model->isUserAuth();
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->model->registrationUser($_POST);
        }

        $this->view->render($page, $meta, $scripts);
    }
}
