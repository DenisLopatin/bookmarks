<?php

namespace Sessions;

interface ISessions
{
    public function set(string $key, string|array $value): void;
    public function get(string $key): string|array;
    public function remove(string $key): bool;
    public function debug(): void;
    public function saveUserRegistrationData(array $data): void;
    public function successfulRegistration(string $userID, string $name, string $surname, string $email): void;
    public function successfulEmailVerify(string $userID, string $name, string $surname, string $email): void;
    public function successfulLogin(string $userID, string $name, string $surname, string $email, int $admin, string $regDate): void;
    public function logout(): void;
    public function changeUserData($name, $surname): void;
}
