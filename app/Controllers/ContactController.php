<?php

namespace App\Controllers;

use sigawa\mvccore\Request;
use sigawa\mvccore\Response;
use sigawa\mvccore\Controller;
use App\Services\ContactService;

class ContactController extends Controller
{
    protected ContactService $contactService;

    public function __construct()
    {
        $this->contactService = new ContactService();
    }

    public function index(Request $request, Response $response)
    {
        $this->setLayout('Main');
        return $this->render('contact');
    }

    public function submit(Request $request, Response $response)
    {
        if (!$request->isPost()) {
            return $response->json(['error' => 'Invalid request method.'], 405);
        }

        $data = $request->getBody();
        $result = $this->contactService->createContact($data);

        if ($result['success']) {
            return $response->json(['message' => $result['message']]);
        }

        return $response->json(['error' => $result['message']], 400);
    }
}
