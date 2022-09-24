<?php

namespace Core;
use Database\Database;
use Sessions\Sessions;
use Valitron\Validator;

final class App
{
    public static function init(): void
    {
        session_start([ 'name' => 'bookmarks', 'cookie_httponly' => true, 'cookie_lifetime' => 604800 ]);
        error_reporting(-1);
        date_default_timezone_set('Europe/Moscow');
        set_error_handler(['Errors\\ErrorHandler', 'errorHandler']);
        set_exception_handler(['Errors\\ErrorHandler', 'exceptionHandler']);
        register_shutdown_function(['Errors\\ErrorHandler', 'shutdownFunction']);
        ob_start();
    }
}
