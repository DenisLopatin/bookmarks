<?php

namespace Models;

class LogoutModel extends Model
{
    public function logout(): void
    {
        $this->sessions->logout();
        redirect();
    }
}
