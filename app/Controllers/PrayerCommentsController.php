<?php

namespace App\Controllers;

use sigawa\mvccore\Request;
use sigawa\mvccore\Response;
use sigawa\mvccore\Controller;
use App\Services\PrayerCommentsService;

class PrayerCommentsController extends Controller
{
    protected PrayerCommentsService $commentsService;

    public function __construct()
    {
        $this->commentsService = new PrayerCommentsService();
    }

    /**
     * Add a new comment to a prayer
     */
    public function comment(Request $request, Response $response, array $params)
    {
        $prayerId = $params['id'] ?? null;
        $data = $request->getBody();

        if (!$prayerId || empty($data['comment'])) {
            return $response->json([
                'success' => false,
                'message' => 'Prayer ID and comment are required.'
            ], 400);
        }

        $commentText = trim($data['comment']);
        // Note: The controller retrieves commenter_name from data['user_name'] 
        // as per the AJAX call in app.js, not data['commenter_name']
        $commenterName = trim($data['user_name'] ?? 'A Church Member'); 
        $churchName = trim($data['church_name'] ?? null);

        $result = $this->commentsService->addComment($prayerId, $commentText, $commenterName, $churchName);

        if ($result['success']) {
            return $response->json([
                'success' => true,
                'message' => 'Comment added successfully.',
                'comment' => $result['comment']
            ]);
        }

        return $response->json([
            'success' => false,
            'message' => $result['message'] // Expects 'message' key from the Service
        ], 400);
    }

    /**
     * Fetch all comments for a given prayer
     */
    public function getComments(Request $request, Response $response, array $params)
    {
        $prayerId = $params['id'] ?? null;

        if (!$prayerId) {
            return $response->json(['success' => false, 'message' => 'Prayer ID is required.'], 400);
        }

        $comments = $this->commentsService->getComments($prayerId);

        return $response->json([
            'success' => true,
            'count' => count($comments),
            'comments' => $comments
        ]);
    }
}
