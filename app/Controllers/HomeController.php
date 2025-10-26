<?php

namespace App\Controllers;

use sigawa\mvccore\Request;
use sigawa\mvccore\Response;
use sigawa\mvccore\Controller;

class HomeController extends Controller
{
    public function index(Request $request, Response $response)
    {
        $this->setLayout('Main');

        // Default statistics
        $stats = [
            (object) ['label' => 'Active Members', 'value' => 1200],
            (object) ['label' => 'Choir Groups', 'value' => 4],
            (object) ['label' => 'Sunday School Kids', 'value' => 300],
            (object) ['label' => 'Years of Ministry', 'value' => 25],
        ];

        // Dummy blog/sermon data (replace later with DB fetch)
        $BLOGS = [
            [
                'id' => 1,
                'title' => 'Walking in Faith',
                'content' => 'Faith is the assurance of things hoped for...',
                'featured_image' => 'sermon1.jpg',
            ],
            [
                'id' => 2,
                'title' => 'The Power of Prayer',
                'content' => 'Prayer brings us closer to God...',
                'featured_image' => 'sermon2.jpg',
            ],
            [
                'id' => 3,
                'title' => 'Serving the Community',
                'content' => 'As Christians, we are called to serve...',
                'featured_image' => 'sermon3.jpg',
            ],
        ];

        // Pass everything to the view
        return $this->render('home', [
            'title' => 'Home - AIPCA St. Dominic Church',
            'stats' => $stats,
            'BLOGS' => $BLOGS,
        ]);
    }
}
