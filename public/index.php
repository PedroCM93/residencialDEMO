<?php
$controller = preg_replace('/[^a-zA-Z0-9]/', '', $_GET['controller'] ?? 'app');
$method = preg_replace('/[^a-zA-Z0-9]/', '', $_GET['method'] ?? 'index');

$className = ucfirst($controller) . "Controller";
$controllerPath = __DIR__ . "/../app/controllers/$className.php";

if (!file_exists($controllerPath)) {
    http_response_code(404);
    die("Controller file not found");
}

require_once($controllerPath);

if (!class_exists($className)) {
    http_response_code(500);
    die("Controller class $className not found");
}

$instance = new $className();

if (!method_exists($instance, $method)) {
    http_response_code(404);
    die("Method $method not found");
}

$instance->$method();
