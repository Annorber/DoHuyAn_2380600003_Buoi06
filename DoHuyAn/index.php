<?php
session_start();
require_once 'app/config/database.php';
require_once 'app/models/ProductModel.php';

$url = $_GET['url'] ?? '';
$url = trim($url, '/');
$url = filter_var($url, FILTER_SANITIZE_URL);
$url = explode('/', $url);

// Remove project folder prefix if present in the URL path
if (isset($url[0]) && (strtolower($url[0]) === 'dohuyan' || strtolower($url[0]) === 'webbanhang')) {
    array_shift($url);
}

// If at root, default to Product controller to show products
if (empty($url) || (count($url) === 1 && $url[0] === '')) {
    $url = ['product', 'index'];
}

// RESTful API Routing
if (isset($url[0]) && $url[0] === 'api') {
    require_once 'api/index.php';
    exit();
}

// Original MVC Routing
$controllerName = isset($url[0]) && $url[0] != '' ? ucfirst($url[0]) . 'Controller' : 'DefaultController';
$action = isset($url[1]) && $url[1] != '' ? $url[1] : 'index';

if (!file_exists('app/controllers/' . $controllerName . '.php')) {
    die('Controller not found');
}
require_once 'app/controllers/' . $controllerName . '.php';

$controller = new $controllerName();
if (!method_exists($controller, $action)) {
    die('Action not found');
}
call_user_func_array([$controller, $action], array_slice($url, 2));