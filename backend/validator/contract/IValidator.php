<?php

namespace Validator\contract;

interface IValidator
{
    public function required(array $data, array $requiredFields): array;
    public function minLength(string $fields, int $requiredLength): bool;
    public function maxLength(string $fields, int $requiredLength): bool;
    public function email(string $email): bool;
    public function equals(string $first, string $second): bool;
    public function match(string $string, $regexp): bool;
    public function getSiteFailedData(): array;
    public function getProfileFailedData(): array;
    public function getRegistrationFailedData(): array;
    public function registrationUserDataValidate(array $userRegistrationData): bool;
    public function profileDataValidate(string $name, string $surname): bool;
    public function siteDataValidate(array $siteData): bool;
}
