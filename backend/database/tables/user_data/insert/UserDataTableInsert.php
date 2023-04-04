<?php

namespace Database\tables\user_data\insert;

trait UserDataTableInsert
{
    public final function insertUserData(string $userID, string $emailVerifyToken): bool
    {
        $mysqli_stmt = $this->mysqli->prepare(
            'INSERT INTO user_data(userID, email_verify_token, email_verify_date) 
                   VALUES(?, ?, date_add(now(), INTERVAL 10 MINUTE))'
        );
        $mysqli_stmt->bind_param('is', $userID, $emailVerifyToken);
        return $mysqli_stmt->execute();
    }
}
