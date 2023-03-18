<?php

namespace Controllers;

final class EmailVerifyController extends Controller
{
    final public function index(): void
    {
        $this->model->isUserEmailVerified();
        $this->model->emailVerify($_GET);
    }
}
