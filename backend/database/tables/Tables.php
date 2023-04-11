<?php

namespace Database\tables;
use Database\Database;
use mysqli_stmt;

class Tables extends Database
{
    protected final function select(mysqli_stmt $mysqli_stmt, array $bindParams, $first = true): array
    {
        $params_types = $bindParams['types'];
        $params = $bindParams['params'];
        $mysqli_stmt->bind_param($params_types , ...$params);
        $mysqli_stmt->execute();
        $mysqli_result = $mysqli_stmt->get_result();

        if (!$mysqli_result->num_rows) {
            return [];
        }

        $result = $mysqli_result->fetch_all(MYSQLI_ASSOC);
        return $first ? $result[0] : $result;
    }
}
