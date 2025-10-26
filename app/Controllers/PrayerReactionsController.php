<?php

namespace App\Controllers;

use sigawa\mvccore\Request;
use sigawa\mvccore\Response;
use sigawa\mvccore\Controller;
use App\Services\PrayerReactionsService;
use Throwable;

class PrayerReactionsController extends Controller
{
    protected PrayerReactionsService $reactionService;

    public function __construct()
    {
        $this->reactionService = new PrayerReactionsService();
    }

    /**
     * Handle a reaction (emoji or keyword)
     */
    public function react(Request $request, Response $response, array $params)
{
    try {
        $prayerId = $params['id'] ?? null;
        $data = json_decode(file_get_contents('php://input'), true) ?? [];

        error_log("🔥 REACT CALLED for Prayer ID: " . json_encode($params));
        error_log("📦 Incoming data: " . json_encode($data));

        if (!$prayerId) {
            return $response->json(['success' => false, 'message' => 'Prayer ID is required.'], 400);
        }

        $reactionType = trim($data['reaction'] ?? '');
        if (!$reactionType) {
            return $response->json(['success' => false, 'message' => 'Reaction type is required.'], 400);
        }

        $userIp = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
        error_log("👤 IP: $userIp, Reaction: $reactionType");

        $result = $this->reactionService->reactToPrayer((int)$prayerId, $reactionType, $userIp);

        error_log("✅ Reaction result: " . json_encode($result));

        if ($result['success']) {
            return $response->json([
                'success' => true,
                'message' => 'Reaction recorded successfully.',
                'reaction' => $reactionType,
                'total' => $result['total'] ?? 0,
                'reactions' => $result['reactions'] ?? []
            ]);
        }

        return $response->json([
            'success' => false,
            'message' => $result['error'] ?? 'Unable to process reaction.'
        ], 400);
    } catch (\Throwable $e) {
        error_log("[PrayerReactionsController] 💥 Error: " . $e->getMessage());
        return $response->json([
            'success' => false,
            'message' => 'Server error: ' . $e->getMessage()
        ], 500);
    }
}



    /**
     * Fetch all reactions for a given prayer
     */
    public function getReactions(Request $request, Response $response, array $params)
    {
        try {
            $prayerId = $params['id'] ?? null;

            if (!$prayerId) {
                return $response->json([
                    'success' => false,
                    'message' => 'Prayer ID is required.'
                ], 400);
            }

            $result = $this->reactionService->getReactionsGrouped((int)$prayerId);

            if ($result['success']) {
                return $response->json([
                    'success' => true,
                    'prayer_id' => (int)$prayerId,
                    'reactions' => $result['reactions']
                ]);
            }

            return $response->json([
                'success' => false,
                'message' => $result['error'] ?? 'Failed to fetch reactions.',
                'reactions' => []
            ], 400);

        } catch (Throwable $e) {
            error_log("[PrayerReactionsController::getReactions] Error: " . $e->getMessage());

            return $response->json([
                'success' => false,
                'message' => 'Server error: ' . $e->getMessage(),
                'reactions' => []
            ], 500);
        }
    }
}
