<?php

use App\Controllers\GalleryController;

$router->get('/sermons-and-media/media-gallery', [GalleryController::class, 'index']);