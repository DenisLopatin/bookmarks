<?php

namespace Database;
use mysqli;
use mysqli_stmt;
use DatabaseTrait\users\select\UsersTableSelect;
use DatabaseTrait\user_data\select\UserDataTableSelect;
use DatabaseTrait\users\insert\UsersTableInsert;
use DatabaseTrait\user_data\insert\UserDataTableInsert;
use DatabaseTrait\users\update\UsersTableUpdate;
use DatabaseTrait\user_data\update\UserDataTableUpdate;
use DatabaseTrait\users\delete\UsersTableDelete;
use DatabaseTrait\user_data\delete\UserDataTableDelete;

final class Database implements IDatabase
{
    protected mysqli $mysqli;
    use UsersTableSelect;
    use UserDataTableSelect;
    use UsersTableInsert;
    use UserDataTableInsert;
    use UsersTableUpdate;
    use UserDataTableUpdate;
    use UsersTableDelete;
    use UserDataTableDelete;

    public function __construct()
    {
        $this->mysqli = new mysqli(
            DB_HOSTNAME, DB_USERNAME, DB_PASSWORD, DB_DATABASE, DB_PORT
        );
    }

    final public function getMysqliObject(): mysqli
    {
        return $this->mysqli;
    }

    final protected function select(mysqli_stmt $mysqli_stmt, array $bindParams): array
    {
        $params_types = $bindParams['types'];
        $params = $bindParams['params'];
        $mysqli_stmt->bind_param($params_types , ...$params);
        $mysqli_stmt->execute();
        $mysqli_result = $mysqli_stmt->get_result();

        if (!$mysqli_result->num_rows) {
            return [];
        }

        return $mysqli_result->fetch_all(MYSQLI_ASSOC)[0];
    }
}
