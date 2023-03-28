<?php

namespace Router;
use Cache\Cache;
use Database\Database;
use Errors\ShowErrorPage;
use Mail\Mail;
use Sessions\Sessions;
use Upload\Upload;
use Validator\Validator;

final class Router extends Routes {
    private static string $currentPage;

    final public static function getRouter(string $pathToPage): void
    {
        self::$currentPage = remove_query_params($pathToPage);

        if (array_key_exists(self::$currentPage, self::$routes)) {
            self::getMVC(self::getMVCNames());
        } else {
            ShowErrorPage::show404PageForClient();
        }
    }

    private static function getMVCNames(): array
    {
        $viewClassName = 'Views\\' . 'View';
        $modelClassName = 'Models\\' . self::$routes[self::$currentPage]['controller'] . 'Model';
        $controllerClassName = 'Controllers\\' . self::$routes[self::$currentPage]['controller'] . 'Controller';
        return [ 'model' => $modelClassName, 'view' => $viewClassName, 'controller' => $controllerClassName ];
    }

    private static function getMVC(array $mvc): void
    {
        $model = new $mvc['model'](new Database(), new Validator(), new Mail(), new Sessions(), new Cache(), new Upload());
        $view = new $mvc['view']();
        self::transferControlToController(new $mvc['controller']($model, $view));
    }

    private static function transferControlToController($controller): void
    {
        $action = self::$routes[self::$currentPage]['action'];
        $page = self::$routes[self::$currentPage]['page'];
        $meta = self::$routes[self::$currentPage]['meta'];
        $scripts = self::$routes[self::$currentPage]['scripts'];
        $controller->$action($page, $meta, $scripts);
    }
}
