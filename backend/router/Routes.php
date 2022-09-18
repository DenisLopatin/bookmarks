<?php

namespace Router;

class Routes
{
    protected static array $routes = [
        '/' => [
            'controller' => 'Main',
            'action' => 'index',
            'page' => 'index.php',
            'meta' => [
                'title' => 'Bookmarks | Главная страница',
                'description' => 'Быстрый доступ к вашим избранным сайтам, создание заметок, надежное хранение конфиденциальной информации и интернет каталог',
                'keywords' => 'bookmarks, закладки, заметки, интернет каталог',
            ],
            'scripts' => [ SCRIPTS . 'index\\index.js' ]
        ],
        '/registration' => [
            'controller' => 'Registration',
            'action' => 'index',
            'page' => 'registration.php',
            'meta' => [
                'title' => 'Bookmarks | Страница регистрации',
                'description' => 'Зарегистрируйтесь на сайте и получите полный доступ к приложению бесплатно',
                'keywords' => 'bookmarks, регистрация',
            ],
            'scripts' => [],
        ],
    ];
}
