<?php

namespace Database\tables\catalog\insert;

trait CatalogTableInsert
{
    public final function insertSiteToCatalog(string $category, string $heading, string $description, string $imagePath, string $url): bool
    {
        $mysqli_stmt = $this->mysqli->prepare(
            'INSERT INTO catalog(category, heading, description, imagePath, url) VALUES(?, ?, ?, ?, ?)'
        );
        $mysqli_stmt->bind_param('sssss', $category, $heading, $description, $imagePath, $url);
        return $mysqli_stmt->execute();
    }
}
