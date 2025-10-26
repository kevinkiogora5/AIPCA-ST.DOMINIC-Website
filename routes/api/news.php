<?php

use App\Controllers\NewsController;

// Display all church news (main listing page)
$router->get('/news', [NewsController::class, 'index']);

// Display a single news article by its ID
$router->get('/news/{id}', [NewsController::class, 'show']);