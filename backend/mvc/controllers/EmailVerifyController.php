<?php

namespace Controllers;

final class EmailVerifyController extends Controller
{
    public final function index(): void
    {
        $this->model->isUserEmailVerified();
        $this->model->emailVerify($_GET);
    }
}
