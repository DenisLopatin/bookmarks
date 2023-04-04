<?php

namespace Database\commands;
use Database\contract\RemoteStorage;
use Database\tables\catalog\CatalogTable;
use Database\tables\user_data\contract\UserDataRemoteStorage;
use Database\tables\users\contract\UsersRemoteStorage;

final class Commands
{
    public function __construct(
        public readonly RemoteStorage & UsersRemoteStorage $usersCommands,
        public readonly RemoteStorage & UserDataRemoteStorage $userDataCommands,
        public readonly CatalogTable $catalogCommands,
    ) {}
}
