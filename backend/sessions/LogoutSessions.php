<?php

namespace Sessions;

trait LogoutSessions
{
    public function logout(): void
    {
        unset($_SESSION['user']);
        unset($_SESSION['user_is_auth']);
        unset($_SESSION['email_confirmed']);
    }
}
