<?php

namespace DatabaseTrait\users\delete;

trait UsersTableDelete
{
    final public function deleteUserByID(string $id): bool
    {
        $mysqli_stmt = $this->mysqli->prepare('DELETE FROM users WHERE id = ?');
        $mysqli_stmt->bind_param('s', $id);
        return $mysqli_stmt->execute();
    }
}
