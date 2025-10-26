<?php

use App\Controllers\HomeController;

$router->get('/home', [HomeController::class, 'index']);