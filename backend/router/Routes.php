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
            'scripts' => [ SCRIPTS . '__build/homepage.js' ]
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
        '/login' => [
            'controller' => 'Login',
            'action' => 'index',
            'page' => 'login.php',
            'meta' => [
                'title' => 'Bookmarks | Страница авторизации',
                'description' => 'Авторизуйтесь на сайте и продолжите пользоваться приложением',
                'keywords' => 'bookmarks, авторизация',
            ],
            'scripts' => [],
        ],
        '/logout' => [
            'controller' => 'Logout',
            'action' => 'index',
            'page' => 'logout.php',
            'meta' => [
                'title' => 'Bookmarks | Страница выхода',
                'description' => 'Уход с сайта',
                'keywords' => 'bookmarks',
            ],
            'scripts' => [],
        ],
        '/email-verify' => [
            'controller' => 'EmailVerify',
            'action' => 'index',
            'page' => 'verify.php',
            'meta' => [
                'title' => 'Bookmarks | Страница верификации',
                'description' => 'Верификация адреса электронной почты',
                'keywords' => 'bookmarks',
            ],
            'scripts' => [],
        ],
        '/password-recover' => [
            'controller' => 'PasswordRecover',
            'action' => 'index',
            'page' => 'password-recover.php',
            'meta' => [
                'title' => 'Bookmarks | Страница сброса пароля',
                'description' => 'Сброс пароля',
                'keywords' => 'bookmarks',
            ],
            'scripts' => [],
        ],
        '/changing-password' => [
            'controller' => 'ChangingPassword',
            'action' => 'index',
            'page' => 'changing-password.php',
            'meta' => [
                'title' => 'Bookmarks | Страница восстановления пароля',
                'description' => 'Восстановление пароля',
                'keywords' => 'bookmarks',
            ],
            'scripts' => [],
        ],
        '/about' => [
            'controller' => 'About',
            'action' => 'index',
            'page' => 'about.php',
            'meta' => [
                'title' => 'Bookmarks | Об авторе',
                'description' => 'Об авторе приложения bookmarks.su',
                'keywords' => 'об авторе, автор',
            ],
            'scripts' => [],
        ],
        '/sitemap' => [
            'controller' => 'Sitemap',
            'action' => 'index',
            'page' => 'sitemap.php',
            'meta' => [
                'title' => 'Bookmarks | Карта сайта',
                'description' => 'Карта сайта приложения bookmarks.su',
                'keywords' => 'карта сайта',
            ],
            'scripts' => [],
        ],
        '/feedback' => [
            'controller' => 'Feedback',
            'action' => 'index',
            'page' => 'feedback.php',
            'meta' => [
                'title' => 'Bookmarks | Обратная связь',
                'description' => 'Страница обратной связи приложения bookmarks.su',
                'keywords' => 'обратная связь',
            ],
            'scripts' => [],
        ],
        '/profile' => [
            'controller' => 'Profile',
            'action' => 'index',
            'page' => 'profile.php',
            'meta' => [
                'title' => 'Bookmarks | Страница профиля',
                'description' => 'Страница личного профиля на сайте bookmarks.su',
                'keywords' => 'профиль',
            ],
            'scripts' => [],
        ],
        '/catalog' => [
            'controller' => 'Catalog',
            'action' => 'index',
            'page' => 'catalog/catalog.php',
            'meta' => [
                'title' => 'Bookmarks | Каталог сайтов',
                'description' => 'Каталог сайтов: качественные интернет ресурсы различной тематики с описанием',
                'keywords' => 'каталог, каталог сайтов',
            ],
            'scripts' => [SCRIPTS . '/__build/catalog.js'],
        ],
    ];
}
