<?php

namespace sessions\traits;

trait LogoutSessions
{
    public final function logout(): bool
    {
        unset($_SESSION['random_sites']);
        unset($_SESSION['user']);
        unset($_SESSION['user_is_auth']);
        unset($_SESSION['email_confirmed']);

        return true;
    }
}
