<?php

require __DIR__ . '/../vendor/autoload.php';

use Framework\Container\Container;
use Framework\Http\Request;
use Framework\Routing\Router;

$container = new Container();
$router = new Router($container);
$container->instance(Router::class, $router);

$routesFile = __DIR__ . '/../app/routes.php';
if (is_file($routesFile)) {
	require $routesFile;
}

$request = Request::capture();
$response = $router->dispatch($request);
$response->send();


