<?php

namespace Validator\contract;

interface DataValidator
{
    public function getSiteFailedData(): array;
    public function getProfileFailedData(): array;
    public function getRegistrationFailedData(): array;
    public function registrationUserDataValidate(array $userRegistrationData): bool;
    public function profileDataValidate(string $name, string $surname): bool;
    public function siteDataValidate(array $siteData): bool;
}
