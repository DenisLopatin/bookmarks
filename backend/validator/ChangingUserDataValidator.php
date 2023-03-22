<?php

namespace Validator;

trait ChangingUserDataValidator
{
    public array $userChangingFailedData = [];

    final public function nameAndSurnameValidate(string $name, string $surname): bool {
        if (!$this->match($name, '/^[a-zа-яё]{2,}$/iu')) {
            $this->userChangingFailedData[] = 'Имя пользователя должно содержать только символы 
            латиницы и/или кириллицы и быть не менее двух символов';
        }

        if (!$this->match($surname, '/^[a-zа-яё]{2,}$/iu')) {
            $this->userChangingFailedData[] = 'Фамилия пользователя должна содержать только символы 
            латиницы и/или кириллицы и быть не менее двух символов';
        }

        if(!$this->minLength($name, 2)) {
            $this->userChangingFailedData[] = 'Имя пользователя должно состоять минимум из двух символов';
        }

        if (!$this->maxLength($name, 12)) {
            $this->userChangingFailedData[] = 'Имя пользователя должно быть не длиннее двенадцати символов';
        }

        if(!$this->minLength($surname, 2)) {
            $this->userChangingFailedData[] = 'Фамилия пользователя должна состоять минимум из двух символов';
        }

        if (!$this->maxLength($surname, 12)) {
            $this->userChangingFailedData[] = 'Фамилия пользователя должна быть не длиннее двенадцати символов';
        }

        return empty($this->userChangingFailedData);
    }
}
