<?php

require_once './vendor/autoload.php';
Dotenv\Dotenv::createImmutable(__DIR__)->load();

session_start();

define('PATH_ROOT', __DIR__);
define('PATH_VIEW', __DIR__ . '/views/');
define('PATH_LAYOUT', __DIR__ . '/views/layouts/');


require_once PATH_ROOT . '/router/web.php';
