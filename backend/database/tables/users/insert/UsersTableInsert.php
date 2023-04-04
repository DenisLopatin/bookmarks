<?php

namespace Database\tables\users\insert;

trait UsersTableInsert
{
    public final function insertUser(string $name, string $surname, string $email, string $password): bool
    {
        $mysqli_stmt = $this->mysqli->prepare(
            'INSERT INTO users(name, surname, email, password) VALUES(?, ?, ?, ?)'
        );
        $mysqli_stmt->bind_param('ssss', $name, $surname, $email, $password);
        return $mysqli_stmt->execute();
    }
}
