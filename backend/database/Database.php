<?php

namespace Database;
use Database\contract\RemoteStorage;
use mysqli;

abstract class Database implements RemoteStorage
{
    protected mysqli $mysqli;

    public function __construct()
    {
        $this->mysqli = new mysqli(
            DB_HOSTNAME, DB_USERNAME, DB_PASSWORD, DB_DATABASE, DB_PORT
        );
    }

    public final function getMysqliObject(): mysqli
    {
        return $this->mysqli;
    }
}
