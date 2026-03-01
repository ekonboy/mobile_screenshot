<?php
header('Content-Type: application/json');
error_reporting(0);
ini_set('display_errors', 0);

try {
    require_once __DIR__ . '/../../config/database.php';
    $db = DatabaseConfig::getInstance();
    
    echo json_encode([
        'success' => true,
        'message' => 'API funcionando correctamente',
        'connection' => 'MySQL OK'
    ]);
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}
?>
