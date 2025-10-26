<?php

namespace App\Services;

use PDO;
use DateTime;
use Throwable;
use sigawa\mvccore\Application;

class PrayerReactionsService
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Application::$app->db->pdo;
    }

    // 🔑 NEW HELPER: Fetch the grouped reactions array for immediate return
    private function getUpdatedReactionsGrouped(int $prayerId): array
    {
        $result = $this->getReactionsGrouped($prayerId);
        return $result['reactions'] ?? [];
    }

    /**
     * Add a reaction (emoji) to a prayer
     */
    public function reactToPrayer(int $prayerId, string $reactionType, ?string $userIp = null): array
    {
        try {
            $userIp = $userIp ?? ($_SERVER['REMOTE_ADDR'] ?? 'unknown');

            // Check if the prayer exists
            $stmt = $this->db->prepare("SELECT id FROM prayers WHERE id = :id AND status = 'approved'");
            $stmt->execute([':id' => $prayerId]);
            $prayer = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$prayer) {
                return ['success' => false, 'error' => 'Prayer not found or not approved yet.'];
            }

            // 🔒 Check if this IP already reacted to this prayer
            $check = $this->db->prepare("SELECT id, reaction FROM prayer_reactions WHERE prayer_id = :pid AND ip_address = :ip LIMIT 1");
            $check->execute([':pid' => $prayerId, ':ip' => $userIp]);
            $existing = $check->fetch(PDO::FETCH_ASSOC);

            if ($existing) {
                // Optional: if they react with a different emoji, update it instead
                if ($existing['reaction'] !== $reactionType) {
                    $update = $this->db->prepare("UPDATE prayer_reactions SET reaction = :reaction, created_at = :created WHERE id = :id");
                    $update->execute([
                        ':reaction' => $reactionType,
                        ':created'  => (new DateTime())->format('Y-m-d H:i:s'),
                        ':id'       => $existing['id']
                    ]);
                    
                    // Return grouped reactions after successful update
                    return [
                        'success' => true,
                        'message' => 'Reaction updated successfully.',
                        'reaction' => $reactionType,
                        'total' => $this->getTotalReactions($prayerId), // <--- FIX: Added total count
                        'reactions' => $this->getUpdatedReactionsGrouped($prayerId)
                    ];
                }

                // Reaction is the same, just return current stats
                return [
                    'success' => true,
                    'message' => 'Reaction maintained.',
                    'reaction' => $reactionType,
                    'total' => $this->getTotalReactions($prayerId), // <--- FIX: Added total count
                    'reactions' => $this->getUpdatedReactionsGrouped($prayerId)
                ];
            }

            // 🆕 Insert new reaction
            $insert = $this->db->prepare("
                INSERT INTO prayer_reactions (prayer_id, reaction, ip_address, created_at)
                VALUES (:pid, :reaction, :ip, :created)
            ");
            $insert->execute([
                ':pid'      => $prayerId,
                ':reaction' => $reactionType,
                ':ip'       => $userIp,
                ':created'  => (new DateTime())->format('Y-m-d H:i:s')
            ]);

            // Return grouped reactions after successful insert
            return [
                'success' => true,
                'reaction' => $reactionType,
                'total' => $this->getTotalReactions($prayerId), // <--- FIX: Added total count
                'reactions' => $this->getUpdatedReactionsGrouped($prayerId)
            ];

        } catch (Throwable $e) {
            error_log("Reaction failed: " . $e->getMessage());
            return ['success' => false, 'error' => 'Unable to process reaction.'];
        }
    }

    /**
     * Count all reactions for a given prayer
     */
    private function getTotalReactions(int $prayerId): int
    {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM prayer_reactions WHERE prayer_id = :pid");
        $stmt->execute([':pid' => $prayerId]);
        return (int) $stmt->fetchColumn();
    }

    /**
     * Get all reactions grouped by emoji for a prayer
     */
    public function getReactionsGrouped(int $prayerId): array
    {
        try {
            $stmt = $this->db->prepare("SELECT reaction, COUNT(*) as count FROM prayer_reactions WHERE prayer_id = :pid GROUP BY reaction");
            $stmt->execute([':pid' => $prayerId]);
            $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

            $reactions = [];
            foreach ($rows as $r) {
                $reactions[$r['reaction']] = (int)$r['count'];
            }

            return ['success' => true, 'reactions' => $reactions];
        } catch (Throwable $e) {
            error_log("Failed to fetch reactions: " . $e->getMessage());
            return ['success' => false, 'reactions' => []];
        }
    }
}
