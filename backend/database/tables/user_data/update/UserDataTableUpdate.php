<?php

namespace Database\tables\user_data\update;

trait UserDataTableUpdate
{
    public final function updateEmailVerifyDataByUserID(string $userID): bool
    {
        $mysqli_stmt = $this->mysqli->prepare(
            'UPDATE user_data 
             SET email_verify_token = NULL, email_verify = TRUE, email_verify_date = NULL 
             WHERE userID = ?'
        );
        $mysqli_stmt->bind_param('s', $userID);
        return $mysqli_stmt->execute();
    }

    public final function updatePasswordRecoverDataByUserID(string $userID, string $token = null, string $date = null): bool
    {
        $mysqli_stmt = $this->mysqli->prepare(
            'UPDATE user_data SET password_recover_token = ?, password_recover_date = ? WHERE userID = ?'
        );
        $mysqli_stmt->bind_param('sss', $token, $date, $userID);
        return $mysqli_stmt->execute();
    }
}
