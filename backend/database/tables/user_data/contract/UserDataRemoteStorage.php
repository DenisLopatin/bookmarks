<?php

namespace Database\tables\user_data\contract;

interface UserDataRemoteStorage
{
    public function deleteUserDataByUserID(string $userID): bool;
    public function insertUserData(string $userID, string $emailVerifyToken): bool;
    public function selectUserDataByUserID(string $userID): array;
    public function selectUserDataByEmailVerifyToken(string $token): array;
    public function selectUserDataByPasswordRecoverToken(string $token): array;
    public function updateEmailVerifyDataByUserID(string $userID): bool;
    public function updatePasswordRecoverDataByUserID(string $userID, string $token = null, string $date = null): bool;
}
