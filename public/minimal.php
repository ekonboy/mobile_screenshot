<?php
// Versión mínima para pruebas
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<!DOCTYPE html><html><head><title>Mobile Screenshot - Minimal</title></head><body>";
echo "<h1>🚀 Mobile Screenshot - Versión Mínima</h1>";

echo "<h2>Estado del sistema</h2>";

// Test básico
try {
    // Simular variables de servidor
    $_SERVER['HTTP_USER_AGENT'] = $_SERVER['HTTP_USER_AGENT'] ?? 'Mozilla/5.0 (iPhone)';
    $_SERVER['REQUEST_URI'] = $_SERVER['REQUEST_URI'] ?? '/mobile_screenshot/';
    $_SERVER['HTTP_HOST'] = $_SERVER['HTTP_HOST'] ?? 'localhost';
    
    echo "✅ Variables servidor configuradas<br>";
    
    // Test config
    require_once __DIR__ . '/../config/app.php';
    echo "✅ Configuración cargada<br>";
    
    // Test DB
    require_once __DIR__ . '/../config/database.php';
    $db = DatabaseConfig::getInstance();
    echo "✅ Base de datos conectada<br>";
    
    // Test detección móvil
    $isMobile = AppConfig::isMobile();
    echo "✅ Detección dispositivo: " . ($isMobile ? 'Móvil' : 'Escritorio') . "<br>";
    
    echo "<h2>Interfaz de subida (móvil)</h2>";
    
    if ($isMobile) {
        echo "<div style='background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 20px; border-radius: 10px; color: white;'>";
        echo "<h3>Subir Imágenes</h3>";
        echo "<form method='post' enctype='multipart/form-data'>";
        echo "<input type='file' name='images[]' multiple accept='image/*' style='margin: 10px 0;'><br>";
        echo "<button type='submit' style='background: #FF6B6B; color: white; border: none; padding: 10px 20px; border-radius: 20px; cursor: pointer;'>Subir</button>";
        echo "</form>";
        echo "</div>";
    } else {
        echo "<p style='color: blue;'>Detectado escritorio - redirigiendo a galería...</p>";
        echo "<script>setTimeout(() => window.location.href='gallery.php', 2000);</script>";
    }
    
    echo "<h2>Enlaces de prueba</h2>";
    echo '<a href="gallery.php">Ir a Galería</a><br>';
    echo '<a href="simple.php">Test Completo</a><br>';
    
} catch (Exception $e) {
    echo "<h2>❌ Error</h2>";
    echo "<p style='color: red;'>" . $e->getMessage() . "</p>";
    echo "<p>Archivo: " . $e->getFile() . ":" . $e->getLine() . "</p>";
}

echo "<hr>";
echo "<p><small>Si ves esta página, Apache funciona. El problema está en el código original.</small></p>";
echo "</body></html>";
?>
