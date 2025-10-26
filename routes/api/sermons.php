<?php

use App\Controllers\SermonsController;

$router->get('/sermons-and-media', [SermonsController::class, 'index']);