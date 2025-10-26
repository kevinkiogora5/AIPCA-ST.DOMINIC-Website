<?php

namespace App\Controllers;

use sigawa\mvccore\Request;
use sigawa\mvccore\Response;
use sigawa\mvccore\Controller;

class MinistriesController extends Controller
{
    public function index(Request $request, Response $response)
    {
        $this->setLayout('Main');
        return $this->render('ministries');
    }
}
