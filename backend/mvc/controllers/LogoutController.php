<?php

namespace Controllers;

final class LogoutController extends Controller
{
    public final function index(): void
    {
        $this->model->logout();
    }
}
