<?php


use Dotenv\Dotenv;
use App\Models\Users;
use sigawa\mvccore\Application;

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");

require_once __DIR__ . '/../vendor/autoload.php';

// Show all errors in development
error_reporting(E_ALL);
ini_set('display_errors', 1);

$dotenv = Dotenv::createImmutable(dirname(__DIR__));
$dotenv->load();

$config = [
    'userClass'  => Users::class,
    'guestClass' => Users::class,
    'db' => [
        'dsn'      => $_ENV['DB_DSN'],
        'user'     => $_ENV['DB_USER'],
        'password' => $_ENV['DB_PASSWORD'],
    ],
];

try {
    // Init the app
    $app = new Application(dirname(__DIR__), $config);

    // Make $app globally available so load.php can access it
    $GLOBALS['app'] = $app;

    // Load routes
    require_once __DIR__ . '/../routes/load.php';
    
    // Run the app
    $app->run();
} catch (\Exception $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
