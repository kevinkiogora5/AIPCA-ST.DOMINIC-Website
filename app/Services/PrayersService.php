<?php

namespace App\Services;

use DateTime;
use PDO;
use sigawa\mvccore\Application;
use Throwable;

class PrayersService
{
    private PDO $db;

    public function __construct()
    {
        // Get the PDO connection from your Application class
        $this->db = Application::$app->db->pdo;
    }

    /**
     * Create a new prayer request
     */
    public function createPrayer(array $data): array
    {
        try {
            $first_name  = trim($data['first_name'] ?? '');
            $last_name   = $data['last_name'] ?? null;
            $email       = $data['email'] ?? null;
            $church_name = $data['church_name'] ?? null;
            $type        = $data['type'] ?? 'public';
            $message     = trim($data['message'] ?? '');
            $created_at  = (new DateTime())->format('Y-m-d H:i:s');
            $status      = ($type === 'private') ? 'approved' : 'pending';
            $reactions   = 0;
            $comments    = 0;

            // Validation
            if (empty($first_name) || empty($message)) {
                return ['success' => false, 'message' => 'Please fill in all required fields.'];
            }

            // Insert into database
            $sql = "INSERT INTO prayers 
                    (first_name, last_name, email, church_name, type, message, reactions, comments, created_at, status)
                    VALUES 
                    (:first_name, :last_name, :email, :church_name, :type, :message, :reactions, :comments, :created_at, :status)";
            
            $stmt = $this->db->prepare($sql);
            $ok = $stmt->execute([
                ':first_name'  => $first_name,
                ':last_name'   => $last_name,
                ':email'       => $email,
                ':church_name' => $church_name,
                ':type'        => $type,
                ':message'     => $message,
                ':reactions'   => $reactions,
                ':comments'    => $comments,
                ':created_at'  => $created_at,
                ':status'      => $status
            ]);

            if ($ok) {
                return [
                    'success' => true,
                    'message' => $type === 'public'
                        ? '🙏 Your prayer has been submitted and is awaiting approval.'
                        : '🙏 Your private prayer has been sent successfully.'
                ];
            }

            return ['success' => false, 'message' => 'Failed to submit prayer. Please try again.'];

        } catch (Throwable $e) {
            error_log("Prayer creation failed: " . $e->getMessage());
            return ['success' => false, 'message' => 'An error occurred while saving your prayer.'];
        }
    }

    /**
     * Get all approved public prayers (for display on website)
     */
    public function getPublicPrayers(): array
    {
        try {
            $sql = "SELECT id, first_name, last_name, church_name, message, created_at
                    FROM prayers
                    WHERE type = 'public' AND status = 'approved'
                    ORDER BY created_at DESC";
            
            $stmt = $this->db->prepare($sql);
            $stmt->execute();

            return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
        } catch (Throwable $e) {
            error_log("Failed to fetch public prayers: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Get a single prayer by ID
     */
    public function getPrayerById(int $id): ?array
    {
        try {
            $stmt = $this->db->prepare("SELECT * FROM prayers WHERE id = :id LIMIT 1");
            $stmt->execute([':id' => $id]);
            $prayer = $stmt->fetch(PDO::FETCH_ASSOC);
            return $prayer ?: null;
        } catch (Throwable $e) {
            error_log("Failed to get prayer by ID: " . $e->getMessage());
            return null;
        }
    }
}
