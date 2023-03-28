<?php

namespace Models;
use DateTime;

final class RegistrationModel extends Model
{
    private string $userEnteredName;
    private string $userEnteredSurname;
    private string $userEnteredEmail;
    private string $userEnteredPassword;
    private string $createdUserVerifyToken;

    final public function isAuthUser(): void
    {
        if ($this->sessions->get('user_is_auth')) {
            redirect();
        }
    }

    final public function registrationUser(array $userRegistrationData): void
    {
        $this->userEnteredName = $userRegistrationData['name'];
        $this->userEnteredSurname = $userRegistrationData['surname'];
        $this->userEnteredEmail = $userRegistrationData['email'];
        $this->userEnteredPassword = $userRegistrationData['password'];
        $this->createdUserVerifyToken = bin2hex(openssl_random_pseudo_bytes(100));

        if (!$this->validator->registrationUserDataValidate($userRegistrationData)) {
            $this->sessions->set('registration_failed', $this->validator->getRegistrationFailedData());
            $this->sessions->saveUserRegistrationData($userRegistrationData);
            redirect($_SERVER['REQUEST_URI']);
        }

        $user_from_database = $this->database->selectUserByUserEmail($this->userEnteredEmail);

        if (empty($user_from_database)) {
            $this->createAccount();
            redirect();
        }

        $user_data_from_database = $this->database->selectUserDataByUserID($user_from_database['id']);
        $userID = $user_from_database['id'];
        $user_email_is_verified = $user_data_from_database['email_verify'];
        $user_email_verify_date = $user_data_from_database['email_verify_date'];

        if ($user_email_is_verified) {
            $this->sessions->set(
                'registration_failed', [ 'Пользователь с таким адресом электронной почты уже зарегистрирован' ]
            );
            redirect($_SERVER['REQUEST_URI']);
        }

        if ($this->shouldAccountBeReleased($user_email_verify_date)) {
            $this->database->deleteUserDataByUserID($userID);
            $this->database->deleteUserByID($userID);
            $this->createAccount();
            redirect();
        }

        $this->sessions->set('registration_failed',
            [
                "Пользователь с таким адресом электронной почты уже зарегистрирован, но не подтвердил свой аккаунт. Если
                вы уверены, что адрес $this->userEnteredEmail принадлежит вам, то подождите 10 минут и повторите попытку.
                Он будет освобожден для вас"
            ]
        );
        redirect($_SERVER['REQUEST_URI']);
    }

    final protected function shouldAccountBeReleased(string $emailVerifyDate): bool
    {
        $currentTimestamp = new DateTime();
        $endOfEmailVerificationTimestamp = new DateTime($emailVerifyDate);

        return $currentTimestamp > $endOfEmailVerificationTimestamp;
    }

    final protected function createAccount(): void
    {
        $password_with_hash = password_hash($this->userEnteredPassword, PASSWORD_BCRYPT);
        $this->database->insertUser($this->userEnteredName, $this->userEnteredSurname, $this->userEnteredEmail, $password_with_hash);
        $userID = $this->database->getMysqliObject()->insert_id;
        $this->database->insertUserData($userID, $this->createdUserVerifyToken);
        $this->sessions->successfulRegistration($userID, $this->userEnteredName, $this->userEnteredSurname, $this->userEnteredEmail);
        $this->mail->sendRegistrationMessage($this->userEnteredEmail, $this->createdUserVerifyToken);
    }
}
