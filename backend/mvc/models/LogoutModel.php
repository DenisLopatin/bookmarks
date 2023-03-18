<?php

namespace Models;

final class LogoutModel extends Model
{
    final public function logout(): void
    {
        $this->sessions->logout();
        redirect();
    }
}
