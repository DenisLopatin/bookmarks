<?php

namespace Sessions\contract;

interface SessionStorage
{
    public function saveUserRegistrationData(array $data): bool;
    public function successfulRegistration(string $userID, string $name, string $surname, string $email): bool;
    public function successfulLogin(string $userID, string $name, string $surname, string $email, int $admin, string $regDate): bool;
    public function logout(): bool;
    public function changeUserData($name, $surname): bool;
}
