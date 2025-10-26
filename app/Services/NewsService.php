<?php

namespace App\Services;

use PDO;
use sigawa\mvccore\Application;
use Throwable;

class NewsService
{
    private PDO $db;

    public function __construct()
    {
        // Get PDO instance from the main Application class
        $this->db = Application::$app->db->pdo;
    }

    /**
     * Fetch all published church news (latest first)
     */
    public function getAllNews(): array
    {
        try {
            $sql = "SELECT id, title, subtitle, featured_image, author, created_at
                    FROM news
                    WHERE deleted_at IS NULL
                    ORDER BY created_at DESC";

            $stmt = $this->db->prepare($sql);
            $stmt->execute();

            return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
        } catch (Throwable $e) {
            error_log('Failed to fetch church news: ' . $e->getMessage());
            return [];
        }
    }

    /**
     * Fetch a single church news article by ID
     */
    public function getNewsById(int $id): ?array
    {
        try {
            $stmt = $this->db->prepare(
                "SELECT id, title, subtitle, content, featured_image, author, created_at
                 FROM news 
                 WHERE id = :id AND deleted_at IS NULL
                 LIMIT 1"
            );

            $stmt->execute([':id' => $id]);
            $news = $stmt->fetch(PDO::FETCH_ASSOC);

            return $news ?: null;
        } catch (Throwable $e) {
            error_log('Failed to fetch news by ID: ' . $e->getMessage());
            return null;
        }
    }
}
