<?php

namespace Validator;
use Interfaces\Validation;
use Validator\contract\DataValidator;
use Validator\traits\CatalogValidator;
use Validator\traits\ProfileValidator;
use Validator\traits\RegistrationValidator;

final class Validator implements Validation, DataValidator
{
    use RegistrationValidator;
    use ProfileValidator;
    use CatalogValidator;

    public final function required(array $data, array $requiredFields): array
    {
        $empty_fields = [];

        foreach ($requiredFields as $key => $value) {
            if(empty($data[$key])) {
                $empty_fields[$key] = "Поле $value является обязательным для заполнения";
            }
        }

        return $empty_fields;
    }

    public final function minLength(string $fields, int $requiredLength): bool
    {
        return mb_strlen($fields) >= $requiredLength;
    }

    public final function maxLength(string $fields, int $requiredLength): bool
    {
        return mb_strlen($fields) <= $requiredLength;
    }

    public final function email(string $email): bool
    {
        return filter_var($email, FILTER_VALIDATE_EMAIL);
    }

    public final function equals(string $first, string $second): bool
    {
        return $first === $second;
    }

    public final function match(string $string, $regexp): bool
    {
        preg_match($regexp, $string, $result);

        return !empty($result);
    }

    public final function getSiteFailedData(): array
    {
        return $this->siteFailedData;
    }

    public final function getProfileFailedData(): array
    {
        return $this->profileFailedData;
    }

    public final function getRegistrationFailedData(): array
    {
        return $this->registrationFailedData;
    }
}
