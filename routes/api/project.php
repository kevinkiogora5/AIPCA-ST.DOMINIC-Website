<?php

use App\Controllers\ProjectsController;

// Display all ongoing church projects
$router->get('/projects', [ProjectsController::class, 'index']);

// Display a specific project's progress and media
$router->get('/projects/track/{id}', [ProjectsController::class, 'trackProjectProgress']);
