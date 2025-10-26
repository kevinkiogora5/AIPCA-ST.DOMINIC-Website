<?php

namespace App\Controllers;

use sigawa\mvccore\Request;
use sigawa\mvccore\Response;
use sigawa\mvccore\Controller;
use App\Services\NewsService;

class NewsController extends Controller
{
    protected NewsService $newsService;

    public function __construct()
    {
        $this->newsService = new NewsService();
    }

    /**
     * Display all church news for users
     */
    public function index(Request $request, Response $response)
    {
        $this->setLayout('Main');

        // Fetch all news using the service
        $NEWS = $this->newsService->getAllNews();

        // Render your view and pass $NEWS to it
        return $this->render('news', [
            'NEWS' => $NEWS
        ]);
    }

    /**
     * Display a single news article by ID (for /news/{id})
     */
    public function show(Request $request, Response $response, array $args)
{
    $id = (int)($args['id'] ?? 0);
    $this->setLayout('Main');

    if ($id <= 0) {
        return $this->render('errors/404', [
            'message' => 'Invalid news ID.'
        ]);
    }

    $news = $this->newsService->getNewsById($id);

    if (!$news) {
        return $this->render('errors/404', [
            'message' => 'The requested news article could not be found.'
        ]);
    }

    return $this->render('newsview', [
        'news' => $news
    ]);
}

}
