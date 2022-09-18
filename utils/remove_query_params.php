<?php

function remove_query_params(string $pathToPage): string
{
    return preg_split('#\?#', $pathToPage)[0];
}
