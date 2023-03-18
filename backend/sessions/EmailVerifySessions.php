<?php

namespace Sessions;

trait EmailVerifySessions
{
    final public function successfulEmailVerify(string $userID, string $name, string $surname, string $email): void
    {
        $_SESSION['user']['id'] = $userID;
        $_SESSION['user']['name'] = $name;
        $_SESSION['user']['surname'] = $surname;
        $_SESSION['user']['email'] = $email;
        $_SESSION['user']['fullname'] = $name . ' ' . $surname;
        $_SESSION['user_is_auth'] = true;
        $_SESSION['email_confirmed'] = true;
        $_SESSION['email_verify_successful'] = true;
    }
}
