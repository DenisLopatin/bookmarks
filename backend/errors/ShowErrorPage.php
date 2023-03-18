<?php

namespace Errors;

final class ShowErrorPage
{
    final public static function show404PageForClient(): void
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

    final public static function showErrorPageForClient(): void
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
