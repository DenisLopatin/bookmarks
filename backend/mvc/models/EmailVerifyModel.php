<?php

namespace Models;
use DateTime;

final class EmailVerifyModel extends Model
{
    final public function isUserEmailVerified(): void
    {
        if ($this->sessions->get('email_confirmed')) {
            redirect();
        }
    }

    final public function emailVerify($queryParam): void
    {
        $verify_token = $queryParam['token'] ?? '';

        if (!$verify_token) {
            redirect();
        }

        $user_data_from_database = $this->database->selectUserDataByEmailVerifyToken($verify_token);

        if (empty($user_data_from_database)) {
            redirect();
        }

        $userID = $user_data_from_database['userID'];
        $user_email_verify_date = $user_data_from_database['email_verify_date'];

        if ($this->shouldAccountBeDeactivated($user_email_verify_date)) {
            $this->sessions->set(
                'email_verify_failed',
                'Вы не успели подтвердить ваш адрес электронной почты в указанное время. 
                Ваш аккаунт был деактивирован и удален'
            );
            $this->sessions->logout();
            $this->database->deleteUserDataByUserID($userID);
            $this->database->deleteUserByID($userID);
            redirect();
        }

        $this->database->updateEmailVerifyDataByUserID($userID);
        $this->prepareUserToApp($userID);
    }

    final protected function shouldAccountBeDeactivated(string $emailVerifyDate): bool
    {
        $currentTimestamp = new DateTime();
        $endOfEmailVerificationTimestamp = new DateTime($emailVerifyDate);

        return $currentTimestamp > $endOfEmailVerificationTimestamp;
    }

    final protected function prepareUserToApp(string $userID): void
    {
        $user_from_database = $this->database->selectUserByUserID($userID);
        $user_id = $user_from_database['id'];
        $user_name = $user_from_database['name'];
        $user_surname = $user_from_database['surname'];
        $user_email = $user_from_database['email'];
        $this->sessions->successfulEmailVerify($user_id, $user_name, $user_surname, $user_email);
        redirect();
    }
}
