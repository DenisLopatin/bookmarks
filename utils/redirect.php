<?php

function redirect(string $https = '/'): void
{
    header("Location: $https");
    exit();
}
