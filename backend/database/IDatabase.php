<?php

namespace Database;
use mysqli;

interface IDatabase
{
    public function getMysqliObject(): mysqli;
    public function selectUserByUserID(string $userID): array;
    public function selectUserByUserEmail(string $email): array;
    public function selectUserDataByUserID(string $userID): array;
    public function selectUserDataByEmailVerifyToken(string $token): array;
    public function selectUserDataByPasswordRecoverToken(string $token): array;
    public function insertUser(string $name, string $surname, string $email, string $password): bool;
    public function insertUserData(string $userID, string $emailVerifyToken): bool;
    public function updateUserPasswordByUserID(string $userID, string $password): bool;
    public function updateUserFullnameByUserID($userID, $name, $surname): bool;
    public function updateEmailVerifyDataByUserID(string $userID): bool;
    public function updatePasswordRecoverDataByUserID(string $userID, string $token = null, string $date = null): bool;
    public function deleteUserByID(string $id): bool;
    public function deleteUserDataByUserID(string $userID): bool;
}
