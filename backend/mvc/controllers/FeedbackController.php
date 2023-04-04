<?php

namespace Controllers;

class FeedbackController extends Controller
{
    public final function index(string $page, array $meta, array $scripts): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->model->sendFeedback($_POST);
        }

        $this->view->render($page, $meta, $scripts);
    }
}
