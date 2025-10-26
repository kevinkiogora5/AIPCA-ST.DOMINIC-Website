<?php

namespace App\Services;

use PDO;
use sigawa\mvccore\Application;
use Throwable;

class SermonsService
{
    private PDO $db;

    public function __construct()
    {
        // Get PDO instance from the main Application class
        $this->db = Application::$app->db->pdo;
    }

    /**
     * Fetch all sermons (latest first)
     */
    public function getAllSermons(): array
    {
        try {
            $sql = "SELECT id, title, description, preacher, date, cover_image, youtube_link
                    FROM sermons
                    WHERE deleted_at IS NULL
                    ORDER BY date DESC";

            $stmt = $this->db->prepare($sql);
            $stmt->execute();

            return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
        } catch (Throwable $e) {
            error_log('Failed to fetch sermons: ' . $e->getMessage());
            return [];
        }
    }
}
