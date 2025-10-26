<?php

use App\Controllers\LeadersController;

$router->get('/about-us/leaders', [LeadersController::class, 'index']);