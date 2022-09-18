<?php

use Core\App;
use Router\Router;

require_once 'vendor/autoload.php';
require_once 'config/config.php';
require_once 'utils/index.php';

App::init();
Router::getRouter($_SERVER['REQUEST_URI']);
