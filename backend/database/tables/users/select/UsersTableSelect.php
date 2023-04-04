<?php

namespace Database\tables\users\select;

trait UsersTableSelect
{
    public final function selectUserByUserID(string $userID): array
    {
        $mysqli_stmt = $this->mysqli->prepare('SELECT * FROM users WHERE id = ?');
        return $this->select($mysqli_stmt, [ 'types' => 's', 'params' => [ $userID ] ]);
    }

    public final function selectUserByUserEmail(string $email): array
    {
        $mysqli_stmt = $this->mysqli->prepare('SELECT * FROM users WHERE email = ?');
        return $this->select($mysqli_stmt, [ 'types' => 's', 'params' => [ $email ] ]);
    }
}
