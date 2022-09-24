<?php

namespace Validator;

class Validator
{
    use RegistrationValidator;

    public function required(array $data, array $requiredFields): array
    {
        $empty_fields = [];

        foreach ($requiredFields as $key => $value) {
            if(empty($data[$key])) {
                $empty_fields[$key] = "Поле $value является обязательным для заполнения";
            }
        }

        return $empty_fields;
    }

    public function minLength(string $fields, int $requiredLength): bool
    {
        return mb_strlen($fields) >= $requiredLength;
    }

    public function maxLength(string $fields, int $requiredLength): bool
    {
        return mb_strlen($fields) <= $requiredLength;
    }

    public function email(string $email): bool
    {
        return filter_var($email, FILTER_VALIDATE_EMAIL);
    }

    public function equals(string $first, string $second): bool
    {
        return $first === $second;
    }

    public function match(string $string, $regexp): bool
    {
        preg_match($regexp, $string, $result);

        return !empty($result);
    }
}
