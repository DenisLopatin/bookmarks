<?php

namespace Models;

final class EmailVerifyModel extends Model
{
    public final function emailVerify($queryParam): void
    {
        $verify_token = $queryParam['token'] ?? '';

        if (!$verify_token) {
            redirect();
        }

        $user_data_from_database = $this->dbCommands->userDataCommands->selectUserDataByEmailVerifyToken($verify_token);

        if (empty($user_data_from_database)) {
            redirect();
        }

        $userID = $user_data_from_database['userID'];
        $user_email_verify_date = $user_data_from_database['email_verify_date'];

        if ($this->shouldDataBeCleared($user_email_verify_date)) {
            $this->sessions->set(
                'email_verify_failed',
                'Вы не успели подтвердить ваш адрес электронной почты в указанное время. 
                Ваш аккаунт был деактивирован и удален'
            );
            $this->sessions->logout();
            $this->dbCommands->userDataCommands->deleteUserDataByUserID($userID);
            $this->dbCommands->usersCommands->deleteUserByID($userID);
            redirect();
        }

        $this->dbCommands->userDataCommands->updateEmailVerifyDataByUserID($userID);
        $this->prepareUserToApp($userID);
    }

    protected final function prepareUserToApp(string $userID): void
    {
        $user_from_database = $this->dbCommands->usersCommands->selectUserByUserID($userID);
        $user_id = $user_from_database['id'];
        $user_name = $user_from_database['name'];
        $user_surname = $user_from_database['surname'];
        $user_email = $user_from_database['email'];
        $user_registration_date = $user_from_database['email'];
        $this->sessions->successfulLogin($user_id, $user_name, $user_surname, $user_email, 0, $user_registration_date);
        redirect();
    }
}
