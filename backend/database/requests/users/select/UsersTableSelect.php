<?php

namespace DatabaseTrait\users\select;

trait UsersTableSelect
{
    final public function selectUserByUserID(string $userID): array
    {
        $mysqli_stmt = $this->mysqli->prepare('SELECT * FROM users WHERE id = ?');
        return $this->select($mysqli_stmt, [ 'types' => 's', 'params' => [ $userID ] ]);
    }

    final public function selectUserByUserEmail(string $email): array
    {
        $mysqli_stmt = $this->mysqli->prepare('SELECT * FROM users WHERE email = ?');
        return $this->select($mysqli_stmt, [ 'types' => 's', 'params' => [ $email ] ]);
    }
}
