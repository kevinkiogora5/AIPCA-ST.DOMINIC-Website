<?php

namespace App\Controllers;

use sigawa\mvccore\Request;
use sigawa\mvccore\Response;
use sigawa\mvccore\Controller;
use App\Services\SermonsService;

class SermonsController extends Controller
{
    protected SermonsService $sermonsService;

    public function __construct()
    {
        $this->sermonsService = new SermonsService();
    }

    /**
     * Display all sermons for users
     */
    public function index(Request $request, Response $response)
    {
        $this->setLayout('Main');

        // Fetch all sermons using the service
        $SERMONS = $this->sermonsService->getAllSermons();

        // Render your view and pass $SERMONS to it
        return $this->render('sermons', [
            'SERMONS' => $SERMONS
        ]);
    }
}
