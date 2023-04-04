<?php

namespace Database\tables\user_data;
use Database\tables\Tables;
use Database\tables\user_data\contract\UserDataRemoteStorage;
use Database\tables\user_data\delete\UserDataTableDelete;
use Database\tables\user_data\insert\UserDataTableInsert;
use Database\tables\user_data\select\UserDataTableSelect;
use Database\tables\user_data\update\UserDataTableUpdate;

class UserDataTable extends Tables implements UserDataRemoteStorage
{
    use UserDataTableDelete;
    use UserDataTableInsert;
    use UserDataTableSelect;
    use UserDataTableUpdate;
}
