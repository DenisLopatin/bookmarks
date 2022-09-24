<?php

namespace DatabaseTrait\users\delete;

trait UsersTableDelete
{
    public function deleteUserByID(string $id): bool
    {
        $mysqli_stmt = $this->mysqli->prepare('DELETE FROM users WHERE id = ?');
        $mysqli_stmt->bind_param('s', $id);
        return $mysqli_stmt->execute();
    }

    public function deleteUserDataByUserID(string $userID): bool
    {
        $mysqli_stmt = $this->mysqli->prepare('DELETE FROM user_data WHERE userID = ?');
        $mysqli_stmt->bind_param('s', $userID);
        return $mysqli_stmt->execute();
    }
}
