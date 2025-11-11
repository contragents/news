<?php

use classes\Config;
error_reporting(E_ALL);
ini_set('display_errors', 1);
include_once __DIR__ . '/autoload.php';

if (Config::isDev()) {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
}

$path = parse_url($_SERVER['REQUEST_URI'])['path'];
$pathParts = explode('/', $path);

$controller = ucfirst($pathParts[1]) . 'Controller';

if (count($pathParts) > 2 || class_exists($controller)) {

    $action = trim($pathParts[2] ?? '');

    if (method_exists($controller, $action . 'Action') || $action == '') {
        print (new $controller($action, $_REQUEST))->Run();
    } else {
        BaseController::forbidden();
    }

    exit;
}

print (new BaseController('', $_REQUEST))->run();

