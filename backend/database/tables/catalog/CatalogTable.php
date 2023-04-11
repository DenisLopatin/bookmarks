<?php

namespace Database\tables\catalog;
use Database\tables\catalog\insert\CatalogTableInsert;
use Database\tables\catalog\select\CatalogTableSelect;
use Database\tables\Tables;

class CatalogTable extends Tables
{
    use CatalogTableInsert;
    use CatalogTableSelect;
}
