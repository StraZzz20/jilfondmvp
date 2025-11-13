<?php

use Framework\Routing\Router;
use App\Controller\HomeController;
use App\Middleware\HeaderMiddleware;
use App\Middleware\CookieMiddleware;

/** @var Router $router */
$router->get('/', [HomeController::class, 'index'], [HeaderMiddleware::class]);
$router->get('/hello/{name}', [HomeController::class, 'hello'], [HeaderMiddleware::class, CookieMiddleware::class]);


