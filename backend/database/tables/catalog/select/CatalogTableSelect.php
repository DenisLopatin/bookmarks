<?php

namespace Database\tables\catalog\select;

trait CatalogTableSelect
{
    public final function getRandomSitesForCatalog(int $limit): array
    {
        $mysqli_stmt = $this->mysqli->prepare('SELECT * FROM catalog ORDER BY RAND() LIMIT ?');
        return $this->select($mysqli_stmt, [ 'types' => 'i', 'params' => [ $limit ] ], false);
    }
}
