<?php

namespace sessions\traits;

trait RegistrationSessions
{
    public final function saveUserRegistrationData(array $data): bool
    {
        $_SESSION['registration_data']['name'] = $data['name'];
        $_SESSION['registration_data']['surname'] = $data['surname'];
        $_SESSION['registration_data']['email'] = $data['email'];

        return true;
    }

    public final function successfulRegistration(string $userID, string $name, string $surname, string $email): bool
    {
        $_SESSION['user']['id'] = $userID;
        $_SESSION['user']['name'] = $name;
        $_SESSION['user']['surname'] = $surname;
        $_SESSION['user']['email'] = $email;
        $_SESSION['user']['fullname'] = $name . ' ' . $surname;
        $_SESSION['user_is_auth'] = true;
        $_SESSION['registration_successful'] = true;

        return true;
    }
}
