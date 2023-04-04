<?php

namespace Errors;

final class ErrorPages
{
    public static final function show404PageForClient(): void
    {
        $meta = [
            'title' => 'Страница не найдена',
            'description' => 'Страница не найдена. Возможно, она была перенесена или удалена',
            'keywords' => '',
        ];
        $page = '404.php';
        $scripts = [];
        require_once TEMPLATES . 'site/content.php';
    }

    public static final function showErrorPageForClient(): void
    {
        $meta = [
            'title' => 'Внутренняя ошибка сервера',
            'description' => 'Что-то пошло не так. Невозможно отобразить страницу.',
            'keywords' => '',
        ];
        $page = '500.php';
        $scripts = [];
        require_once TEMPLATES . 'site/content.php';
    }
}
