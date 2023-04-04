<?php

namespace Sessions;
use Interfaces\Storage;
use Sessions\contract\SessionStorage;
use Sessions\traits\LoginSessions;
use Sessions\traits\LogoutSessions;
use Sessions\traits\RegistrationSessions;
use Sessions\traits\UserDataChangesSessions;

final class Sessions implements Storage, SessionStorage
{
    use RegistrationSessions;
    use LoginSessions;
    use LogoutSessions;
    use UserDataChangesSessions;

    public final function set(string $key, mixed $value): bool
    {
        $_SESSION[$key] = $value;
        return true;
    }

    public final function get(string $key): mixed
    {
        return $_SESSION[$key] ?? '';
    }

    public final function remove(string $key): bool
    {
        unset($_SESSION[$key]);
        return true;
    }
}
