<?php

namespace DatabaseTrait\users\insert;

trait UsersTableInsert
{
    public function insertUser(string $name, string $surname, string $email, string $password): bool
    {
        $mysqli_stmt = $this->mysqli->prepare('INSERT INTO users(name, surname, email, password) VALUES(?, ?, ?, ?)');
        $mysqli_stmt->bind_param('ssss', $name, $surname, $email, $password);
        return $mysqli_stmt->execute();
    }

    public function insertUserData(string $userID, string $emailVerifyToken): bool
    {
        $mysqli_stmt = $this->mysqli->prepare(
            'INSERT INTO user_data(userID, email_verify_token, email_verify_date) VALUES(?, ?, date_add(now(), INTERVAL 10 MINUTE))'
        );
        $mysqli_stmt->bind_param('is', $userID, $emailVerifyToken);
        return $mysqli_stmt->execute();
    }
}
