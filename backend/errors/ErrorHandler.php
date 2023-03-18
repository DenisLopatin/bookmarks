<?php

namespace Errors;

use Error;
use Exception;

final class ErrorHandler
{
    final public static function errorHandler(int $errno, string $err_str, string $err_file, int $err_line, int $code = 500): void
    {
        ob_get_clean();

        if (DEBUG) {
            echo "<pre class='mt-5 mb-5'>";
            echo "Код: $errno <br>Сообщение: $err_str <br>Файл: $err_file <br>Линия: $err_line";
            echo '</pre>';

            die();
        }

        error_log(
            "\t\r Код ошибки: $errno \t\r Сообщение: $err_str \t\r Файл: $err_file \t\r Линия: $err_line \t\r Код ответа: $code \t\r",
            3,
            TMP . 'errors\\errors.log',
        );

        ShowErrorPage::showErrorPageForClient();
    }

    final public static function exceptionHandler(Exception|Error $exception): void
    {
        self::errorHandler(
            $exception->getCode(),
            $exception->getMessage(),
            $exception->getFile(),
            $exception->getLine(),
            $exception->getCode(),
        );
    }

    final public static function shutdownFunction(): void
    {
        $error = error_get_last();

        if (!empty($error) && $error['type'] & (E_ERROR | E_PARSE | E_COMPILE_ERROR | E_CORE_ERROR)) {
            self::errorHandler(
                $error['type'],
                $error['message'],
                $error['file'],
                $error['line'],
                500,
            );
        }
    }
}
