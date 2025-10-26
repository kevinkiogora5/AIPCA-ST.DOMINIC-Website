<?php

namespace App\Controllers;

use sigawa\mvccore\Request;
use sigawa\mvccore\Response;
use sigawa\mvccore\Controller;

class UtilityController extends Controller
{
    private array $allowedDirs;

    public function __construct()
    {
        // Define allowed directories relative to the PUBLIC folder
        $this->allowedDirs = [
            'news'     => realpath(__DIR__ . '/../../public/uploads/news'),
            'projects' => realpath(__DIR__ . '/../../public/uploads/projects'),
            'project_progress'  => realpath(__DIR__ . '/../../public/uploads/project_progress'),
            'sermons'  => realpath(__DIR__ . '/../../public/uploads/sermons'),
            'gallery'  => realpath(__DIR__ . '/../../public/uploads/gallery'),
        ];
    }

    /**
     * Serve a file (image, document, etc.) securely from an allowed directory.
     */
    public function serveFile(Request $request, Response $response)
    {
        $fileParam = $request->getParam('file');
        $dirParam  = $request->getParam('dir');

        if (!$fileParam) {
            return $response->json(['error' => 'No valid file provided'], 404);
        }

        if (!$dirParam) {
            return $response->json(['error' => 'No specific directory provided'], 404);
        }

        if (!isset($this->allowedDirs[$dirParam])) {
            return $response->json(['error' => 'The provided directory is not allowed'], 404);
        }

        $baseDir = $this->allowedDirs[$dirParam];
        if (!$baseDir || !is_dir($baseDir)) {
            return $response->json(['error' => 'Directory does not exist on the server'], 404);
        }

        // Sanitize and build a safe file path
        $file = basename($fileParam);
        $requestedFile = $baseDir . DIRECTORY_SEPARATOR . $file;

        if (!file_exists($requestedFile)) {
            return $response->json(['error' => 'The requested file was not found'], 404);
        }

        // Prevent directory traversal attacks
        if (strpos(realpath($requestedFile), $baseDir) !== 0) {
            return $response->json(['error' => 'Access denied'], 403);
        }

        // Detect file type and serve properly
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mimeType = finfo_file($finfo, $requestedFile);
        finfo_close($finfo);

        $disposition = ($request->getParam('download') === 'true') ? 'attachment' : 'inline';

        header('Content-Description: File Transfer');
        header('Content-Type: ' . $mimeType);
        header('Content-Disposition: ' . $disposition . '; filename="' . basename($requestedFile) . '"');
        header('Expires: 0');
        header('Cache-Control: must-revalidate');
        header('Pragma: public');
        header('Content-Length: ' . filesize($requestedFile));

        readfile($requestedFile);
        exit;
    }
}
