<?php
// Diagnóstico específico para servidor
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<!DOCTYPE html><html><head><title>Server Diagnostics</title></head><body>";
echo "<h1>🔍 Diagnóstico Servidor Mobile Screenshot</h1>";

echo "<h2>1. Información del Servidor</h2>";
echo "PHP Version: " . phpversion() . "<br>";
echo "Server: " . ($_SERVER['SERVER_SOFTWARE'] ?? 'Unknown') . "<br>";
echo "Document Root: " . ($_SERVER['DOCUMENT_ROOT'] ?? 'Not set') . "<br>";
echo "Script Name: " . $_SERVER['SCRIPT_NAME'] . "<br>";
echo "Request URI: " . ($_SERVER['REQUEST_URI'] ?? 'Not set') . "<br>";
echo "HTTPS: " . (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'Yes' : 'No') . "<br>";

echo "<h2>2. Extensiones PHP</h2>";
echo "PDO: " . (extension_loaded('pdo') ? '✅' : '❌') . "<br>";
echo "PDO MySQL: " . (extension_loaded('pdo_mysql') ? '✅' : '❌') . "<br>";
echo "GD: " . (extension_loaded('gd') ? '✅' : '❌') . "<br>";

echo "<h2>3. Configuración PHP</h2>";
echo "Memory Limit: " . ini_get('memory_limit') . "<br>";
echo "Max Execution Time: " . ini_get('max_execution_time') . "<br>";
echo "Upload Max Filesize: " . ini_get('upload_max_filesize') . "<br>";
echo "Post Max Size: " . ini_get('post_max_size') . "<br>";

echo "<h2>4. Permisos de carpetas</h2>";
$dirs = ['../storage', '../storage/uploads', '../storage/thumbs', '../assets'];
foreach ($dirs as $dir) {
    $realPath = realpath($dir);
    if ($realPath) {
        $writable = is_writable($realPath);
        echo "$dir: " . ($writable ? '✅ Writable' : '❌ Not writable') . "<br>";
    } else {
        echo "$dir: ❌ Not found<br>";
    }
}

echo "<h2>5. Test de conexión a base de datos</h2>";
try {
    // Configuración para servidor (ajustar si es necesario)
    $_SERVER['HTTP_HOST'] = $_SERVER['HTTP_HOST'] ?? 'infinit8.es';
    
    require_once __DIR__ . '/../config/database.php';
    $db = DatabaseConfig::getInstance();
    echo "✅ Conexión MySQL exitosa<br>";
    
    // Verificar tablas
    $tables = $db->getConnection()->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
    echo "Tablas encontradas: " . implode(', ', $tables) . "<br>";
    
} catch (Exception $e) {
    echo "❌ Error de conexión: " . $e->getMessage() . "<br>";
    echo "<p><strong>Posibles soluciones:</strong></p>";
    echo "<ul>";
    echo "<li>Verificar credenciales MySQL en config/database.php</li>";
    echo "<li>Confirmar que la base de datos 'mobilescreenshot' existe</li>";
    echo "<li>Revisar que el servidor MySQL permita conexiones externas</li>";
    echo "</ul>";
}

echo "<h2>6. Rutas absolutas</h2>";
echo "Ruta actual: " . __DIR__ . "<br>";
echo "Ruta base: " . dirname(__DIR__) . "<br>";

echo "<h2>7. Configuración de la aplicación</h2>";
try {
    require_once __DIR__ . '/../config/app.php';
    echo "✅ Configuración cargada<br>";
    echo "BASE_URL: " . AppConfig::BASE_URL . "<br>";
    echo "Storage path: " . AppConfig::getStoragePath() . "<br>";
} catch (Exception $e) {
    echo "❌ Error configuración: " . $e->getMessage() . "<br>";
}

echo "<h2>8. Test de archivos incluidos</h2>";
$files = [
    '../src/core/Database.php',
    '../src/core/ImageProcessor.php',
    '../src/models/Image.php',
    '../src/models/Category.php',
    '../src/controllers/UploadController.php'
];

foreach ($files as $file) {
    if (file_exists($file)) {
        echo "$file: ✅ Exists<br>";
    } else {
        echo "$file: ❌ Missing<br>";
    }
}

echo "<hr>";
echo "<h2>📋 Próximos pasos</h2>";
echo "<p>Si todo está en ✅, el problema está en el código original.</p>";
echo "<p>Si hay ❌, corrige esos problemas primero.</p>";

echo "<h2>🔧 Enlaces de prueba</h2>";
echo '<a href="minimal.php">Versión Mínima</a><br>';
echo '<a href="simple.php">Test Completo</a><br>';

echo "</body></html>";
?>
