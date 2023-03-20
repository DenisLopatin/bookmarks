<?php

namespace Sessions;

final class Sessions implements ISessions
{
    use RegistrationSessions;
    use LoginSessions;
    use LogoutSessions;
    use EmailVerifySessions;
    use UserDataChangesSessions;

    final public function set(string $key, string|array $value): void
    {
        $_SESSION[$key] = $value;
    }

    final public function get(string $key): string|array
    {
        return $_SESSION[$key] ?? '';
    }

    final public function remove(string $key): bool
    {
        unset($_SESSION[$key]);
        return true;
    }

    final public function debug(): void
    {
        debug($_SESSION, 1);
    }
}
