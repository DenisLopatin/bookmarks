<?php

namespace Core;

final class App
{
    public static function init(): void
    {
        session_start();
        error_reporting(-1);
        set_error_handler(['Errors\\ErrorHandler', 'errorHandler']);
        set_exception_handler(['Errors\\ErrorHandler', 'exceptionHandler']);
        register_shutdown_function(['Errors\\ErrorHandler', 'shutdownFunction']);
        ob_start();
    }
}
