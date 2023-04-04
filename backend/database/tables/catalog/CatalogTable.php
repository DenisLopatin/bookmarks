<?php

namespace Database\tables\catalog;
use Database\tables\catalog\insert\CatalogTableInsert;
use Database\tables\Tables;

class CatalogTable extends Tables
{
    use CatalogTableInsert;
}
