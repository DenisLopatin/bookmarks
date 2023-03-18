<?php

namespace Controllers;

class ChangingPasswordController extends Controller
{
    final public function index(string $page, array $meta, array $scripts): void
    {
        if ($_SERVER['REQUEST_METHOD'] == 'GET') {
            $this->model->isUserAuth();
            $token = $_GET['token'] ?? '';

            if (!$this->model->shouldPageBeViewed($token)) {
                redirect();
            }
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->model->changePassword($_POST);
        }

        $this->view->render($page, $meta, $scripts);
    }
}
