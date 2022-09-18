<?php

namespace Models;

class RegistrationModel extends MainModel
{
    public function getParamsFromUser()
    {
        $name = $_POST['name'] ?? false;
        $surname = $_POST['surname'] ?? false;
        $email = $_POST['email'] ?? false;
        $password = $_POST['password'] ?? false;
        $password_repeat = $_POST['password_repeat'] ?? false;

        if (!$name || !$surname || !$email || !$password || !$password_repeat) {
            $_SESSION['registration_failed'] = '
            Необходимо заполнить все пункту перед отправкой. Введите данные заново и повторите попытку.
            ';
            redirect($_SERVER['REQUEST_URI']);
        }
    }
}
