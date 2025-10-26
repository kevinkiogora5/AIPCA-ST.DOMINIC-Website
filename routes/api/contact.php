<?php

use App\Controllers\ContactController;

$router->get('/contact-us', [ContactController::class, 'index']);

$router->post('/contact/submit', [ContactController::class, 'submit']);