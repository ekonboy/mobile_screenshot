<?php
header('Content-Type: application/json');
error_reporting(0);
ini_set('display_errors', 0);

try {
    require_once __DIR__ . '/../../src/controllers/GalleryController.php';
    
    $controller = new GalleryController();
    
    $action = $_GET['action'] ?? $_POST['action'] ?? null;
    
    switch ($action) {
        case 'update_category':
            $controller->updateCategory();
            break;
        case 'delete':
            $controller->delete();
            break;
        case 'stats':
            $controller->getStats();
            break;
        default:
            http_response_code(404);
            echo json_encode(['success' => false, 'error' => 'Action not found']);
            break;
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
} catch (Error $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => 'Server error: ' . $e->getMessage()]);
}
