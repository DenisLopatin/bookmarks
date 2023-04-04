<?php

namespace Models;

final class LogoutModel extends Model
{
    public final function logout(): void
    {
        $this->sessions->logout();
        redirect();
    }
}
