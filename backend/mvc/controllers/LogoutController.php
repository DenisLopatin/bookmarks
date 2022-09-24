<?php

namespace Controllers;

final class LogoutController extends Controller
{
    public function index(): void
    {
        $this->model->logout();
    }
}
