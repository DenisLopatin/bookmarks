<?php

use Core\App;
use Router\Router;

require_once 'vendor\autoload.php';
require_once 'config\constants.php';
require_once 'config\db.config.php';
require_once 'utils\index.php';

App::init();
//unset($_SESSION['user']);
//unset($_SESSION['user_is_auth']);
//unset($_SESSION['registration_successful']);
Router::getRouter($_SERVER['REQUEST_URI']);
