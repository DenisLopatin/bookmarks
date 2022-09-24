<?php

function debug(mixed $value, $die = 0): void
{
    echo '<pre>';
    var_dump($value);
    echo '</pre>';

    if ($die) {
        die();
    }
}
