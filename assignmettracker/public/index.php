<?php
/**
 * Main Entry Point
 * Routes requests to appropriate controller methods
 */

// Load configuration first
require_once __DIR__ . '/../config/config.php';

// Start session with secure settings
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Validate session
if (!isset($_SESSION['initiated'])) {
    session_regenerate_id(true);
    $_SESSION['initiated'] = true;
}

require_once __DIR__ . '/../controllers/TaskController.php';

$controller = new TaskController();
$action = $_GET['action'] ?? 'dashboard';

// Sanitize action parameter
$action = preg_replace('/[^a-z-]/', '', strtolower($action));

// Route requests
switch ($action) {
    case 'create':
        $controller->create();
        break;
    case 'edit':
        $controller->edit();
        break;
    case 'delete':
        $controller->delete();
        break;
    case 'toggle-status':
        $controller->toggleStatus();
        break;
    case 'import':
        $controller->import();
        break;
    case 'export':
        $controller->export();
        break;
    case 'analytics':
        $controller->analytics();
        break;
    case 'courses':
    case 'create-course':
    case 'edit-course':
    case 'delete-course':
        require_once __DIR__ . '/../controllers/CoursesController.php';
        $coursesController = new CoursesController();
        switch ($action) {
            case 'courses':
                $coursesController->index();
                break;
            case 'create-course':
                $coursesController->create();
                break;
            case 'edit-course':
                // Handle edit (similar to create)
                $coursesController->index();
                break;
            case 'delete-course':
                $coursesController->delete();
                break;
        }
        break;
    case 'dashboard':
    default:
        $controller->dashboard();
        break;
}
