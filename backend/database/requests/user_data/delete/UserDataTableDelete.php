<?php

namespace DatabaseTrait\user_data\delete;

trait UserDataTableDelete
{
    final public function deleteUserDataByUserID(string $userID): bool
    {
        $mysqli_stmt = $this->mysqli->prepare('DELETE FROM user_data WHERE userID = ?');
        $mysqli_stmt->bind_param('s', $userID);
        return $mysqli_stmt->execute();
    }
}
