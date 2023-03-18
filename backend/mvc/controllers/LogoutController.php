<?php

namespace Controllers;

final class LogoutController extends Controller
{
    final public function index(): void
    {
        $this->model->logout();
    }
}
