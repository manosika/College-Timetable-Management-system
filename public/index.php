<?php
require_once __DIR__ . '/../vendor/autoload.php';

// Load environment variables
$dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/..');
$dotenv->load();

// Start session
session_start();

// Error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Define base path
define('BASE_PATH', dirname(__DIR__));

// Load configuration
$config = require_once BASE_PATH . '/config/database.php';

// Database connection
try {
    $dsn = "mysql:host={$config['host']};dbname={$config['database']};charset={$config['charset']}";
    $pdo = new PDO($dsn, $config['username'], $config['password'], $config['options']);
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

// Simple router
$request = $_SERVER['REQUEST_URI'];
$basePath = '/college-timetable'; // Change this according to your setup

// Remove base path from request
$request = str_replace($basePath, '', $request);

// Parse the request URL
$urlParts = explode('/', trim($request, '/'));
$controller = $urlParts[0] ?? '';
$action = $urlParts[1] ?? '';
$id = $urlParts[2] ?? null;

// Basic routing
switch ($controller) {
    case '':
        require __DIR__ . '/../src/views/home.php';
        break;

    case 'login':
        require __DIR__ . '/../src/controllers/AuthController.php';
        $controller = new App\Controllers\AuthController($pdo);
        $controller->login();
        break;

    case 'logout':
        require __DIR__ . '/../src/controllers/AuthController.php';
        $controller = new App\Controllers\AuthController($pdo);
        $controller->logout();
        break;

    case 'dashboard':
        require __DIR__ . '/../src/controllers/DashboardController.php';
        $controller = new App\Controllers\DashboardController($pdo);
        $controller->index();
        break;

    case 'departments':
        require __DIR__ . '/../src/controllers/DepartmentController.php';
        $controller = new App\Controllers\DepartmentController($pdo);
        
        switch ($action) {
            case 'create':
                $controller->create();
                break;
            case 'edit':
                $controller->edit($id);
                break;
            case 'delete':
                $controller->delete($id);
                break;
            case 'view':
                $controller->view($id);
                break;
            default:
                $controller->index();
                break;
        }
        break;

    default:
        http_response_code(404);
        require __DIR__ . '/../src/views/404.php';
        break;
} 