<?php

namespace App\Services;

use PDO;
use sigawa\mvccore\Application;
use Throwable;

class ProjectsService
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Application::$app->db->pdo;
    }

    /**
     * Fetch all ongoing church projects (newest first)
     */
    public function getAllProjects(): array
    {
        try {
            $sql = "SELECT 
                        id, 
                        title, 
                        subtitle, 
                        images, 
                        progress, 
                        start_date, 
                        expected_end_date, 
                        created_at
                    FROM projects
                    WHERE deleted_at IS NULL
                    ORDER BY created_at DESC";

            $stmt = $this->db->prepare($sql);
            $stmt->execute();
            $projects = $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];

            foreach ($projects as &$project) {
                $project['images'] = !empty($project['images'])
                    ? json_decode($project['images'], true)
                    : [];
            }

            return $projects;
        } catch (Throwable $e) {
            error_log('❌ Failed to fetch all projects: ' . $e->getMessage());
            return [];
        }
    }

    /**
     * Fetch a single project by its ID
     */
    public function getProjectById(int $projectId): ?array
    {
        try {
            $sql = "SELECT 
                        id, 
                        title, 
                        subtitle,
                        images, 
                        progress, 
                        start_date, 
                        expected_end_date, 
                        created_at
                    FROM projects
                    WHERE id = :id AND deleted_at IS NULL
                    LIMIT 1";

            $stmt = $this->db->prepare($sql);
            $stmt->execute([':id' => $projectId]);
            $project = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($project) {
                $project['images'] = !empty($project['images'])
                    ? json_decode($project['images'], true)
                    : [];
                return $project;
            }

            return null;
        } catch (Throwable $e) {
            error_log('❌ Failed to fetch project by ID: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Fetch all progress updates for a given project (public for controller)
     */
    public function getProjectProgress(int $projectId): array
    {
        try {
            $sql = "SELECT 
                        id, 
                        project_id, 
                        description, 
                        progress_percent, 
                        created_at
                    FROM project_progress
                    WHERE project_id = :pid
                    ORDER BY created_at DESC";

            $stmt = $this->db->prepare($sql);
            $stmt->execute([':pid' => $projectId]);
            $progress = $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];

            // Attach related media for each progress update
            foreach ($progress as &$update) {
                $update['media'] = $this->getProgressMedia((int) $update['id']);
            }

            return $progress;
        } catch (Throwable $e) {
            error_log('❌ Failed to fetch progress for project ' . $projectId . ': ' . $e->getMessage());
            return [];
        }
    }

    /**
     * Fetch media files (images/videos) for a given progress update
     */
    private function getProgressMedia(int $progressId): array
    {
        try {
            $sql = "SELECT 
                        id, 
                        file_path, 
                        file_type, 
                        uploaded_at
                    FROM project_media
                    WHERE progress_id = :pid
                    ORDER BY uploaded_at DESC";

            $stmt = $this->db->prepare($sql);
            $stmt->execute([':pid' => $progressId]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
        } catch (Throwable $e) {
            error_log('❌ Failed to fetch media for progress ID ' . $progressId . ': ' . $e->getMessage());
            return [];
        }
    }
}
