<?php

namespace DatabaseTrait\users\update;

trait UsersTableUpdate
{
    final public function updateUserPasswordByUserID(string $userID, string $password): bool
    {
        $this->updatePasswordRecoverDataByUserID($userID);
        $mysqli_stmt = $this->mysqli->prepare(
            'UPDATE users SET password = ? WHERE id = ?'
        );
        $mysqli_stmt->bind_param('ss', $password, $userID);
        return $mysqli_stmt->execute();
    }
}
