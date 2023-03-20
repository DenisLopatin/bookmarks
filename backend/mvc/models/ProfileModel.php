<?php

namespace Models;

class ProfileModel extends Model {
    final public function isUserEmailVerified(): void
    {
        if ($this->sessions->get('email_confirmed') === '') {
            redirect();
        }
    }

    final public function applyChanges(array $userChangesData): void
    {
        $userID = $userChangesData['id'];
        $new_user_name = $userChangesData['name'];
        $new_user_surname = $userChangesData['surname'];

        if (!$this->validator->match($new_user_name, '/^[a-zа-яё]{2,}$/iu')) {
            $this->sessions->set(
                'change_data_failed',
                'Имя пользователя должно содержать только символы латиницы и/или кириллицы'
            );
            redirect($_SERVER['REQUEST_URI']);
        }

        if (!$this->validator->match($new_user_surname, '/^[a-zа-яё]{2,}$/iu')) {
            $this->sessions->set(
                'change_data_failed',
                'Фамилия пользователя должна содержать только символы латиницы и/или кириллицы'
            );
            redirect($_SERVER['REQUEST_URI']);
        }

        $this->database->updateUserFullnameByUserID($userID, $new_user_name, $new_user_surname);

        $this->sessions->changeUserData($new_user_name, $new_user_surname);
        $this->sessions->set('change_data_successful', 'Данные были изменены');
        redirect($_SERVER['REQUEST_URI']);
    }
}
