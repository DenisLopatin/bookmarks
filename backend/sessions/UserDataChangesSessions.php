<?php

namespace Sessions;

trait UserDataChangesSessions
{
    final public function changeUserData($name, $surname): void
    {
        $_SESSION['user']['name'] = $name;
        $_SESSION['user']['surname'] = $surname;
        $_SESSION['user']['fullname'] = $name . ' ' . $surname;
    }
}
