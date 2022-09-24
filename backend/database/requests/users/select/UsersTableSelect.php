<?php

namespace DatabaseTrait\users\select;

trait UsersTableSelect
{
    public function selectUserByUserEmail(string $email): array
    {
        $mysqli_stmt = $this->mysqli->prepare('SELECT userID, email_verify, email_verify_date FROM users JOIN user_data ON email = ?');
        return $this->select($mysqli_stmt, [ 'types' => 's', 'params' => [ $email ] ]);
//        $mysqli_stmt = $this->mysqli->prepare('SELECT * FROM users WHERE email = ?');
//        return $this->select($mysqli_stmt, [ 'types' => 's', 'params' => [ $email ] ]);
    }

    public function selectUserDataByUserID(string $userID): array
    {
        $mysqli_stmt = $this->mysqli->prepare('SELECT * FROM user_data WHERE userID = ?');
        return $this->select($mysqli_stmt, [ 'types' => 's', 'params' => [ $userID ] ]);
    }
}
