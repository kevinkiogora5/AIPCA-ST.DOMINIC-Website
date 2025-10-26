<?php

use App\Controllers\AboutController;


$router->get('/about-us', [AboutController::class, 'index']);