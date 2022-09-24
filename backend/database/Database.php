<?php

namespace Database;
use mysqli;
use mysqli_stmt;
use DatabaseTrait\users\select\UsersTableSelect;
use DatabaseTrait\users\insert\UserTableInsert;
use DatabaseTrait\users\delete\UserTableDelete;

class Database
{
    protected mysqli $mysqli;
    use UsersTableSelect;
    use UserTableInsert;
    use UserTableDelete;

    public function __construct()
    {
        $this->mysqli = new mysqli(
            DB_HOSTNAME, DB_USERNAME, DB_PASSWORD, DB_DATABASE, DB_PORT
        );
    }

    public function getMysqliObject(): mysqli
    {
        return $this->mysqli;
    }

    public function select(mysqli_stmt $mysqli_stmt, array $bindParams): array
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
