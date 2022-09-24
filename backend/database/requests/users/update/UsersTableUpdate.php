<?php

namespace DatabaseTrait\users\update;

trait UsersTableUpdate
{
    public function updateEmailVerifyDataByUserID(string $userID): bool
    {
        $mysqli_stmt = $this->mysqli->prepare(
            'UPDATE user_data SET email_verify_token = NULL, email_verify = TRUE, email_verify_date = NULL WHERE userID = ?'
        );
        $mysqli_stmt->bind_param('s', $userID);
        return $mysqli_stmt->execute();
    }
}
