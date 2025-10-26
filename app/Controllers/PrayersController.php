<?php

namespace App\Controllers;

use sigawa\mvccore\Request;
use sigawa\mvccore\Response;
use sigawa\mvccore\Controller;
use App\Services\PrayersService;

class PrayersController extends Controller
{
    protected PrayersService $prayersService;

    public function __construct()
    {
        $this->prayersService = new PrayersService();
    }

    /**
     * Render the public prayers page
     */
    public function index(Request $request, Response $response)
    {
        $this->setLayout('Main');
        return $this->render('prayers');
    }

    /**
     * Submit a new prayer request
     */
    public function submit(Request $request, Response $response)
    {
        try {
            if (!$request->isPost()) {
                return $response->json([
                    'success' => false,
                    'message' => 'Invalid request method.'
                ], 405);
            }

            $data = $request->getBody();
            $result = $this->prayersService->createPrayer($data);

            return $response->json($result);
        } catch (\Throwable $e) {
            return $response->json([
                'success' => false,
                'message' => 'Server error: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Fetch all verified (approved) public prayers
     */
    public function Public(Request $request, Response $response)
{
    $prayers = $this->prayersService->getPublicPrayers();
    error_log(print_r($prayers, true)); // helps trace issues

    return $response->json($prayers ?? []);
}

}
