<?php

namespace App\Controllers;

use sigawa\mvccore\Request;
use sigawa\mvccore\Response;
use sigawa\mvccore\Controller;
use App\Services\ProjectsService;

class ProjectsController extends Controller
{
    protected ProjectsService $projectsService;

    public function __construct()
    {
        $this->projectsService = new ProjectsService();
    }

    /**
     * Display all ongoing church projects
     */
    public function index(Request $request, Response $response)
    {
        $this->setLayout('Main');

        $projects = $this->projectsService->getAllProjects();

        return $this->render('project', [
            'projects' => $projects
        ]);
    }

    /**
     * Display a specific project's progress (with media)
     * Route: /projects/track/{id}
     */
    public function trackProjectProgress(Request $request, Response $response, array $args)
    {
        $this->setLayout('Main');
        $id = (int)($args['id'] ?? 0);

        if ($id <= 0) {
            return $this->render('errors/404', [
                'message' => 'Invalid project ID.'
            ]);
        }

        // Get project details
        $project = $this->projectsService->getProjectById($id);
        if (!$project) {
            return $this->render('errors/404', [
                'message' => 'The requested project could not be found.'
            ]);
        }

        // Get progress updates (with media)
        $progressUpdates = $this->projectsService->getProjectProgress($id);

        return $this->render('trackprogress', [
            'project' => $project,
            'progress_updates' => $progressUpdates
        ]);
    }
}