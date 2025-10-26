<?php

use App\Controllers\PastorsController;

$router->get('/about-us/pastors', [PastorsController::class, 'index']);