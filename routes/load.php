<?php

use App\Controllers\UtilityController;
use sigawa\mvccore\Router;
use App\Controllers\HomeController;

/**
 * Recursively load all route files from a directory
 */
function loadRoutesFromDirectory($directory, Router $router)
{
    $files = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($directory));
    foreach ($files as $file) {
        if ($file->isFile() && $file->getExtension() === 'php' && $file->getBasename() !== 'load.php') {
            require $file->getPathname();
        }
    }
}

// Get the router from global $app
if (!isset($GLOBALS['app'])) {
    throw new \Exception('Application instance not available for routes.');
}

$router = $GLOBALS['app']->router;

// Load all route files in this directory
loadRoutesFromDirectory(__DIR__, $router);

 // utility controller for servin files
$app->router->get('/servefile', [UtilityController::class, 'serveFile']);

// 👇 Add a default test route
$router->get('/', [HomeController::class, 'index']);
