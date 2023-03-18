<?php

namespace Models;
use DateTime;

final class PasswordRecoverModel extends Model
{
    final public function isUserAuth(): void
    {
        if ($this->sessions->get('user_is_auth')) {
            redirect();
        }
    }

    final public function resetPassword(array $userRecoverData): void
    {
        $user_entered_email = $userRecoverData['email'];

        $user_from_database = $this->database->selectUserByUserEmail($user_entered_email);

        if (empty($user_from_database)) {
            $this->sessions->set(
                'password_recover_successful',
                "Мы отправили письмо с инструкциями по сбросу вашего пароля
                 на ваш адрес электронной почты $user_entered_email"
            );
            redirect();
        }

        $userID = $user_from_database['id'];
        $user_data_from_database = $this->database->selectUserDataByUserID($userID);
        $user_password_recover_token = $user_data_from_database['password_recover_token'];
        $user_password_recover_date = $user_data_from_database['password_recover_date'];

        if (isset($user_password_recover_date) && $this->shouldPasswordRecoverTokenBeCleared($user_password_recover_date)) {
            $this->database->updatePasswordRecoverDataByUserID($userID);
            $this->sessions->set(
                'password_recover_failed',
                "По указанному адресу электронной почты $user_entered_email
                уже была предпринята попытка восстановления пароля. Возможно, вы пытались восстановить его
                некоторое время назад. Предыдущие данные были удалены и процедура восстановления пароля
                готова к работе, повторите попытку"
            );
            redirect();
        }

        if ($user_password_recover_token) {
            $this->sessions->set(
                'password_recover_failed',
                "По указанному адресу электронной почты $user_entered_email уже проходит 
                процедура восстановления пароля."
            );
            redirect();
        }

        $password_recover_token = bin2hex(openssl_random_pseudo_bytes(100));
        $password_recover_date = date('Y-m-d H:i:s', strtotime('+10 minutes'));
        $this->database->updatePasswordRecoverDataByUserID($userID, $password_recover_token, $password_recover_date);

        $this->mail->sendPasswordRecoverMessage($user_entered_email, $password_recover_token);
        $this->sessions->set(
            'password_recover_successful',
            "Мы отправили письмо с инструкциями по сбросу вашего пароля
            на ваш адрес электронной почты $user_entered_email"
        );
        redirect();
    }

    final protected function shouldPasswordRecoverTokenBeCleared(string $passwordRecoverDate): bool
    {
        $currentTimestamp = new DateTime();
        $endOfPasswordRecoverTokenTimestamp = new DateTime($passwordRecoverDate);

        return $currentTimestamp > $endOfPasswordRecoverTokenTimestamp;
    }
}
