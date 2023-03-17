<?php

namespace DatabaseTrait\users\insert;

trait UsersTableInsert
{
    final public function insertUser(string $name, string $surname, string $email, string $password): bool
    {
        $mysqli_stmt = $this->mysqli->prepare(
            'INSERT INTO users(name, surname, email, password) VALUES(?, ?, ?, ?)'
        );
        $mysqli_stmt->bind_param('ssss', $name, $surname, $email, $password);
        return $mysqli_stmt->execute();
    }
}
