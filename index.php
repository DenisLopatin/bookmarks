<?php
// TODO: reset password, database, refactoring, tests
use Core\App;
use Router\Router;

require_once 'vendor\autoload.php';
require_once 'config\constants.php';
require_once 'config\db.config.php';
require_once 'config\smtp.config.php';
require_once 'utils\index.php';

App::init();
Router::getRouter($_SERVER['REQUEST_URI']);
