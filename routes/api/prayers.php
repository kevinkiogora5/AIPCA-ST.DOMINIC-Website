<?php

use App\Controllers\PrayerCommentsController;
use App\Controllers\PrayerReactionsController;
use App\Controllers\PrayersController;


$router->get('/prayers', [PrayersController::class, 'index']);

// Submit a new prayer (POST)
$router->post('/prayers/submit', [PrayersController::class, 'submit']);

// List public prayers (GET)
$router->get('/prayers/public', [PrayersController::class, 'Public']);

// -----------------------
// PRAYER COMMENTS ROUTES
// -----------------------

// Add a comment to a prayer
$router->post('/prayers/{id}/comment', [PrayerCommentsController::class, 'comment']);

// List comments for a prayer
$router->get('/prayers/{id}/comments', [PrayerCommentsController::class, 'getComments']);

// -----------------------
// PRAYER REACTIONS ROUTES
// -----------------------

// React to a prayer (like/share/amen)
$router->post('/prayers/{id}/react', [PrayerReactionsController::class, 'react']);

// Get reaction counts for a prayer
$router->get('/prayers/{id}/reactions', [PrayerReactionsController::class, 'getReactions']);
