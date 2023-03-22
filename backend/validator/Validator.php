<?php

namespace Validator;

final class Validator implements IValidator
{
    use RegistrationValidator;
    use ChangingUserDataValidator;

    final public function required(array $data, array $requiredFields): array
    {
        $empty_fields = [];

        foreach ($requiredFields as $key => $value) {
            if(empty($data[$key])) {
                $empty_fields[$key] = "Поле $value является обязательным для заполнения";
            }
        }

        return $empty_fields;
    }

    final public function minLength(string $fields, int $requiredLength): bool
    {
        return mb_strlen($fields) >= $requiredLength;
    }

    final public function maxLength(string $fields, int $requiredLength): bool
    {
        return mb_strlen($fields) <= $requiredLength;
    }

    final public function email(string $email): bool
    {
        return filter_var($email, FILTER_VALIDATE_EMAIL);
    }

    final public function equals(string $first, string $second): bool
    {
        return $first === $second;
    }

    final public function match(string $string, $regexp): bool
    {
        preg_match($regexp, $string, $result);

        return !empty($result);
    }
}
