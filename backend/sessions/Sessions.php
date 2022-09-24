<?php

namespace Sessions;

final class Sessions
{
    use RegistrationSessions;
    use LoginSessions;
    use LogoutSessions;
    use EmailVerifySessions;

    public function set(string $key, string|array $value): void
    {
        $_SESSION[$key] = $value;
    }

    public function get(string $key): string|array
    {
        return $_SESSION[$key] ?? '';
    }

    public function remove(string $key): bool
    {
        unset($_SESSION[$key]);
        return true;
    }

    public function debug(): void
    {
        debug($_SESSION, 1);
    }
}
