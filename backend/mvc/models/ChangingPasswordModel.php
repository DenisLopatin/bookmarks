<?php

namespace Models;
use DateTime;

final class ChangingPasswordModel extends Model
{
    final public function isUserAuth(): void
    {
        if ($this->sessions->get('user_is_auth')) {
            redirect();
        }
    }

    final public function shouldPageBeViewed(string $token): bool
    {
        return !empty($this->database->selectUserDataByPasswordRecoverToken($token));
    }

    final public function changePassword(array $userChangingPasswordData): void
    {
        $user_entered_password = $userChangingPasswordData['password'];
        $user_entered_password_repeat = $userChangingPasswordData['password_repeat'];
        $token = $userChangingPasswordData['token'] ?? false;

        if (empty($token)) {
            redirect();
        }

        $user = $this->database->selectUserDataByPasswordRecoverToken($token);

        if (empty($user)) {
            $this->sessions->set(
                'changing_password_failed',
                'Пользователь, использующий текущий токен доступа не найден'
            );
            redirect();
        }

        $userID = $user['id'];
        $user_password_recover_token = $user['password_recover_token'];
        $password_recover_date = $user['password_recover_date'];

        if (!$this->validator->equals($token, $user_password_recover_token)) {
            $this->sessions->set(
                'changing_password_failed',
                'Не правильный токен доступа. Попробуйте повторить попытку восстановления
                пароля через 10 минут. Если проблема не исчезнет, то обратитесь к нам через форму обратной связи'
            );
            redirect();
        }

        if ($this->shouldPasswordRecoverTokenBeCleared($password_recover_date)) {
            $this->sessions->set(
                'changing_password_failed',
                'Прошло 10 минут с момента запроса восстановления пароля. Повторите попытку сброса.
                Если по какой-то причине вы не можете уложиться в отведенное время, то сообщите нам об этом
                через форму обратной связи'
            );
            redirect();
        }

        if (!$this->validator->equals($user_entered_password, $user_entered_password_repeat)) {
            $this->sessions->set(
                'changing_password_failed',
                'Введенные пароли не совпадают. Повторите попытку'
            );
            redirect($_SERVER['REQUEST_URI']);
        }

        $password_with_hash = password_hash($user_entered_password, PASSWORD_BCRYPT);
        $this->database->updateUserPasswordByUserID($userID, $password_with_hash);

        $this->sessions->set(
            'changing_password_successful',
            'Пароль был успешно изменен. Вы можете использовать новые данные для входа в приложение'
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
