<?php

declare(strict_types=1);

use Core\App;
use Router\Router;

require_once 'vendor\autoload.php';

Dotenv\Dotenv::createImmutable(__DIR__)->load();

require_once 'config\constants.php';
require_once 'config\db.config.php';
require_once 'config\smtp.config.php';
require_once 'utils\index.php';

App::init();
Router::getRouter($_SERVER['REQUEST_URI']);
