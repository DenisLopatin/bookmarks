<?php

namespace Database\tables\users\delete;

trait UsersTableDelete
{
    public final function deleteUserByID(string $id): bool
    {
        $mysqli_stmt = $this->mysqli->prepare('DELETE FROM users WHERE id = ?');
        $mysqli_stmt->bind_param('s', $id);
        return $mysqli_stmt->execute();
    }
}
