<?php
// Test simple para Apache
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<!DOCTYPE html><html><head><title>Test Mobile Screenshot</title></head><body>";
echo "<h1>🧪 Test Apache Mobile Screenshot</h1>";

echo "<h2>1. Información del servidor</h2>";
echo "PHP Version: " . phpversion() . "<br>";
echo "Server: " . $_SERVER['SERVER_SOFTWARE'] . "<br>";
echo "Document Root: " . $_SERVER['DOCUMENT_ROOT'] . "<br>";
echo "Script Name: " . $_SERVER['SCRIPT_NAME'] . "<br>";

echo "<h2>2. Extensiones PHP</h2>";
echo "PDO: " . (extension_loaded('pdo') ? '✅' : '❌') . "<br>";
echo "PDO MySQL: " . (extension_loaded('pdo_mysql') ? '✅' : '❌') . "<br>";
echo "GD: " . (extension_loaded('gd') ? '✅' : '❌') . "<br>";

echo "<h2>3. Test de conexión a base de datos</h2>";
try {
    require_once __DIR__ . '/../config/database.php';
    $db = DatabaseConfig::getInstance();
    echo "✅ Conexión MySQL exitosa<br>";
    
    $tables = $db->getConnection()->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
    echo "Tablas: " . implode(', ', $tables) . "<br>";
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "<br>";
}

echo "<h2>4. Test de archivos</h2>";
$files = [
    '../src/core/Database.php',
    '../src/controllers/UploadController.php',
    '../src/views/mobile/upload.php'
];

foreach ($files as $file) {
    echo "$file: " . (file_exists($file) ? '✅' : '❌') . "<br>";
}

echo "<h2>5. Test de rutas</h2>";
echo "Base URL: " . ($_SERVER['BASE_URL'] ?? 'No definida') . "<br>";
echo "Request URI: " . ($_SERVER['REQUEST_URI'] ?? 'No definida') . "<br>";

echo "<h2>6. Enlaces de prueba</h2>";
echo '<a href="index.php">Ir a index.php</a><br>';
echo '<a href="gallery.php">Ir a gallery.php</a><br>';

echo "<hr>";
echo "<h2>✅ Test completado</h2>";
echo "<p>Si ves esto, Apache está funcionando correctamente.</p>";

echo "</body></html>";
?>
