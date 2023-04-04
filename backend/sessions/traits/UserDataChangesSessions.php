<?php

namespace sessions\traits;

trait UserDataChangesSessions
{
    public final function changeUserData($name, $surname): bool
    {
        $_SESSION['user']['name'] = $name;
        $_SESSION['user']['surname'] = $surname;
        $_SESSION['user']['fullname'] = $name . ' ' . $surname;

        return true;
    }
}
