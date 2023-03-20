<?php

namespace Models;
use DateTime;

final class LoginModel extends Model
{
    final public function isUserAuth(): void
    {
        if ($this->sessions->get('user_is_auth')) {
            redirect();
        }
    }

    final public function loginUser(array $userLoginData): void
    {
        $user_entered_email = $userLoginData['email'];
        $user_entered_password = $userLoginData['password'];
        $user_from_database = $this->database->selectUserByUserEmail($user_entered_email);

        if (empty($user_from_database)) {
            $this->sessions->set(
                'login_failed', 'Адрес электронной почты или пароль введены не верно. Такого пользователя не существует'
            );
            redirect($_SERVER['REQUEST_URI']);
        }

        $user_data_from_database = $this->database->selectUserDataByUserID($user_from_database['id']);
        $userID = $user_from_database['id'];
        $user_name = $user_from_database['name'];
        $user_surname = $user_from_database['surname'];
        $user_email = $user_from_database['email'];
        $user_password = $user_from_database['password'];
        $user_admin = $user_from_database['admin'];
        $user_registration_date = $user_from_database['registration_date'];
        $email_verify = $user_data_from_database['email_verify'];
        $email_verify_date = $user_data_from_database['email_verify_date'];

        if (!password_verify($user_entered_password, $user_password)) {
            $this->sessions->set(
                'login_failed', 'Адрес электронной почты или пароль введены не верно. Такого пользователя не существует'
            );
            redirect($_SERVER['REQUEST_URI']);
        }

        if ($email_verify) {
            $this->sessions->successfulLogin(
                $userID, $user_name, $user_surname, $user_email, $user_admin, $user_registration_date
            );
            redirect();
        }

        if ($this->shouldAccountBeReleased($email_verify_date)) {
            $this->sessions->set(
                'login_failed', 'Вы не подтвердили ваш адрес электронной почты в течении 10 минут после регистрации аккаунта.
                 Ваш аккаунт был деактивирован и удален'
            );
            $this->database->deleteUserDataByUserID($userID);
            $this->database->deleteUserByID($userID);
            redirect();
        }

        $this->sessions->set(
            'login_failed', 'Адрес электронной почты не подтвержден. Подтвердите его и повторите попытку'
        );
        redirect();
    }

    final protected function shouldAccountBeReleased(string $emailVerifyDate): bool
    {
        $currentTimestamp = new DateTime();
        $endOfEmailVerificationTimestamp = new DateTime($emailVerifyDate);

        return $currentTimestamp > $endOfEmailVerificationTimestamp;
    }
}
