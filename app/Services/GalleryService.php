<?php

namespace App\Services;

use PDO;
use sigawa\mvccore\Application;
use Throwable;

class GalleryService
{
    private PDO $db;

    public function __construct()
    {
        // Get PDO instance from the main Application class
        $this->db = Application::$app->db->pdo;
    }

    /**
     * Fetch all gallery items (latest first)
     */
    public function getAllGallery(): array
    {
        try {
            $sql = "SELECT id, file, alt, event, weekly_link, created_at
                    FROM gallery
                    WHERE deleted_at IS NULL
                    ORDER BY created_at DESC";

            $stmt = $this->db->prepare($sql);
            $stmt->execute();

            return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
        } catch (Throwable $e) {
            error_log('Failed to fetch gallery items: ' . $e->getMessage());
            return [];
        }
    }
}
