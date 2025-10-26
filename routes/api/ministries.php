<?php

use App\Controllers\MinistriesController;

$router->get('/ministries', [MinistriesController::class, 'index']);