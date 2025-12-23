<?php

require __DIR__ . '/vendor/autoload.php';
require __DIR__ . '/bootstrap/database.php';

$c = $_GET['c'] ?? 'auth';
$a = $_GET['a'] ?? 'loginForm';

$controllerClass = "Formacom\\Agenda\\Controllers\\" . ucfirst($c) . "Controller";

if (!class_exists($controllerClass)) {
    die("Controlador no encontrado");
}

$controller = new $controllerClass;

if (!method_exists($controller, $a)) {
    die("Acción no encontrada");
}

$controller->$a();
