<?php

namespace App\Controllers;

use sigawa\mvccore\Request;
use sigawa\mvccore\Response;
use sigawa\mvccore\Controller;
use App\Services\GalleryService;

class GalleryController extends Controller
{
    protected GalleryService $galleryService;

    public function __construct()
    {
        $this->galleryService = new GalleryService();
    }

    /**
     * Display all gallery images and weekly albums
     */
    public function index(Request $request, Response $response)
    {
        $this->setLayout('Main');

        // Fetch all gallery items using the service
        $gallery = $this->galleryService->getAllGallery();

        // Render the gallery view and pass data
        return $this->render('gallery', [
            'gallery' => $gallery
        ]);
    }
}
