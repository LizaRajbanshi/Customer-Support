<?php
session_start();

require_once '../core/Controller.php';
require_once '../core/Model.php';

$url = $_GET['url'] ?? 'auth/login';
$url = explode('/', rtrim($url, '/'));

$controllerName = ucfirst($url[0]) . 'Controller';
$method = $url[1] ?? 'login';

require_once "../app/controllers/$controllerName.php";

$controller = new $controllerName();
$controller->$method();
