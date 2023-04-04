<?php

namespace Database\tables\users;
use Database\tables\Tables;
use Database\tables\users\contract\UsersRemoteStorage;
use Database\tables\users\delete\UsersTableDelete;
use Database\tables\users\insert\UsersTableInsert;
use Database\tables\users\select\UsersTableSelect;
use Database\tables\users\update\UsersTableUpdate;

class UsersTable extends Tables implements UsersRemoteStorage
{
    use UsersTableDelete;
    use UsersTableInsert;
    use UsersTableSelect;
    use UsersTableUpdate;
}
