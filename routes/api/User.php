<?php

use App\controllers\UsersController;

$router->get('/', [UsersController::class, 'index']);
$router->get('/login', [UsersController::class, 'index']);
$router->post('/postlogin', [UsersController::class, 'login']);
$router->get('/signup', [UsersController::class, 'signup']);
$router->post('/create', [UsersController::class, 'createuser']);
$router->post('/logout', [UsersController::class, 'logout']);