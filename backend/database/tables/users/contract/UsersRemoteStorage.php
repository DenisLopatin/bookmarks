<?php

namespace Database\tables\users\contract;

interface UsersRemoteStorage
{
    public function deleteUserByID(string $id): bool;
    public function insertUser(string $name, string $surname, string $email, string $password): bool;
    public function selectUserByUserID(string $userID): array;
    public function selectUserByUserEmail(string $email): array;
    public function updateUserPasswordByUserID(string $userID, string $password): bool;
    public function updateUserFullnameByUserID($userID, $name, $surname): bool;
}
