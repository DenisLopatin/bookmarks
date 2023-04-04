<?php

namespace sessions\traits;

trait LoginSessions
{
    public final function successfulLogin(string $userID, string $name, string $surname, string $email, int $admin, string $regDate): bool
    {
        $_SESSION['user']['id'] = $userID;
        $_SESSION['user']['name'] = $name;
        $_SESSION['user']['surname'] = $surname;
        $_SESSION['user']['email'] = $email;
        $_SESSION['user']['fullname'] = $name . ' ' . $surname;
        $_SESSION['user']['admin'] = boolval($admin);
        $_SESSION['user']['registration_date'] = $regDate;
        $_SESSION['user_is_auth'] = true;
        $_SESSION['email_confirmed'] = true;
        $_SESSION['login_successful'] = true;

        return true;
    }
}
