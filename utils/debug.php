<?php

function debug(mixed $value, bool|int $die = false): void
{
    echo '<pre>';

    if (is_array($value)) {
        array_map('debug', $value);
    } else {
        var_dump($value);
    }

    echo '</pre>';

    if ($die) {
        die;
    }
}
