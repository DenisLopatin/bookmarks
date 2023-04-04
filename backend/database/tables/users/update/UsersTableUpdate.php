<?php

namespace Database\tables\users\update;

trait UsersTableUpdate
{
    public final function updateUserPasswordByUserID(string $userID, string $password): bool
    {
        $this->updatePasswordRecoverDataByUserID($userID);
        $mysqli_stmt = $this->mysqli->prepare(
            'UPDATE users SET password = ? WHERE id = ?'
        );
        $mysqli_stmt->bind_param('ss', $password, $userID);
        return $mysqli_stmt->execute();
    }

    public final function updateUserFullnameByUserID($userID, $name, $surname): bool
    {
        $mysqli_stmt = $this->mysqli->prepare(
            'UPDATE users SET name = ?, surname = ? WHERE id = ?'
        );
        $mysqli_stmt->bind_param('sss', $name, $surname, $userID);
        return $mysqli_stmt->execute();
    }
}
