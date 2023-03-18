<?php

namespace Sessions;

trait RegistrationSessions
{
    final public function saveUserRegistrationData(array $data): void
    {
        $_SESSION['registration_data']['name'] = $data['name'];
        $_SESSION['registration_data']['surname'] = $data['surname'];
        $_SESSION['registration_data']['email'] = $data['email'];
    }

    final public function successfulRegistration(string $userID, string $name, string $surname, string $email): void
    {
        $_SESSION['user']['id'] = $userID;
        $_SESSION['user']['name'] = $name;
        $_SESSION['user']['surname'] = $surname;
        $_SESSION['user']['email'] = $email;
        $_SESSION['user']['fullname'] = $name . ' ' . $surname;
        $_SESSION['user_is_auth'] = true;
        $_SESSION['registration_successful'] = true;
    }
}
