<?php

namespace DatabaseTrait\users\select;

trait UsersTableSelect
{
    public function selectUserByUserID(string $userID): array
    {
        $mysqli_stmt = $this->mysqli->prepare('SELECT * FROM users WHERE id = ?');
        return $this->select($mysqli_stmt, [ 'types' => 's', 'params' => [ $userID ] ]);
    }

    public function selectUserByUserEmail(string $email): array
    {
        $mysqli_stmt = $this->mysqli->prepare('SELECT * FROM users WHERE email = ?');
        return $this->select($mysqli_stmt, [ 'types' => 's', 'params' => [ $email ] ]);
    }

    public function selectUserDataByUserID(string $userID): array
    {
        $mysqli_stmt = $this->mysqli->prepare('SELECT * FROM user_data WHERE userID = ?');
        return $this->select($mysqli_stmt, [ 'types' => 's', 'params' => [ $userID ] ]);
    }

    public function selectUserDataByEmailVerifyToken(string $token): array
    {
        $mysqli_stmt = $this->mysqli->prepare('SELECT * FROM user_data WHERE email_verify_token = ?');
        return $this->select($mysqli_stmt, [ 'types' => 's', 'params' => [ $token ] ]);
    }
}
