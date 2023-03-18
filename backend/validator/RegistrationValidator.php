<?php

namespace Validator;

trait RegistrationValidator
{
    public array $registrationFailedData = [];

    final public function registrationUserDataValidate(array $userRegistrationData): bool
    {
        $empty_fields = $this->required(
            $userRegistrationData,
            [
                'name' => 'имя', 'surname' => 'фамилия', 'email' => 'адрес электронной почты',
                'password' => 'пароль', 'password_repeat' => 'повторите пароль'
            ]
        );

        if(!empty($empty_fields)) {
            foreach ($empty_fields as $error) {
                $this->registrationFailedData[] = $error;
            }
        }

        if (!$this->match($userRegistrationData['name'], '/^[a-zа-яё]{2,}$/iu')) {
            $this->registrationFailedData[] = 'Имя пользователя должно содержать только символы латиницы и/или кириллицы';
        }

        if (!$this->match($userRegistrationData['surname'], '/^[a-zа-яё]{2,}$/iu')) {
            $this->registrationFailedData[] = 'Фамилия пользователя должна содержать только символы латиницы и/или кириллицы';
        }

        if(!$this->minLength($userRegistrationData['name'], 2)) {
            $this->registrationFailedData[] = 'Имя пользователя должно состоять минимум из двух символов';
        }

        if (!$this->maxLength($userRegistrationData['name'], 50)) {
            $this->registrationFailedData[] = 'Имя пользователя должно быть не длиннее пятидесяти символов';
        }

        if(!$this->minLength($userRegistrationData['surname'], 2)) {
            $this->registrationFailedData[] = 'Фамилия пользователя должна состоять минимум из двух символов';
        }

        if (!$this->maxLength($userRegistrationData['surname'], 50)) {
            $this->registrationFailedData[] = 'Фамилия пользователя должна быть не длиннее пятидесяти символов';
        }

        if (!$this->email($userRegistrationData['email'])) {
            $this->registrationFailedData[] = 'Указанный вами адрес электронной почты не валиден';
        }

        if (!$this->equals($userRegistrationData['password'], $userRegistrationData['password_repeat'])) {
            $this->registrationFailedData[] = 'Введенные пароли не совпадают';
        }

        return empty($this->registrationFailedData);
    }
}
