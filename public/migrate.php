<?php
// Migración SQL para servidor
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<!DOCTYPE html><html><head><title>Migración Base de Datos</title></head><body>";
echo "<h1>🗄️ Migración Base de Datos - Servidor</h1>";

// Primero probar conexión
try {
    require_once __DIR__ . '/../config/database.server.php';
    $db = DatabaseConfig::getInstance();
    echo "<p>✅ Conexión a MySQL establecida</p>";
    
    // Ejecutar migración simplificada
    $migrationFile = __DIR__ . '/../database/migrations/002_simple_tables.sql';
    if (file_exists($migrationFile)) {
        $sql = file_get_contents($migrationFile);
        
        // Enable buffered queries
        $connection = $db->getConnection();
        $connection->setAttribute(PDO::MYSQL_ATTR_USE_BUFFERED_QUERY, true);
        
        // Split by semicolon and execute each statement
        $statements = array_filter(array_map('trim', explode(';', $sql)));
        
        echo "<h2>🚀 Ejecutando migración...</h2>";
        
        foreach ($statements as $statement) {
            if (!empty($statement) && !preg_match('/^--/', $statement)) {
                try {
                    $connection->exec($statement);
                    echo "<p>✅ " . substr($statement, 0, 50) . "...</p>";
                } catch (PDOException $e) {
                    if (strpos($e->getMessage(), 'already exists') === false && 
                        strpos($e->getMessage(), 'Duplicate key name') === false) {
                        echo "<p>⚠️ Error: " . $e->getMessage() . "</p>";
                    }
                }
            }
        }
        
        echo "<h2>📊 Verificación final</h2>";
        
        // Verificar tablas
        $tables = $connection->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
        echo "<p>✅ Tablas creadas: " . implode(', ', $tables) . "</p>";
        
        // Verificar categoría por defecto
        $category = $connection->query("SELECT * FROM categories WHERE name = 'Sin categoría'")->fetch();
        if ($category) {
            echo "<p>✅ Categoría por defecto creada</p>";
        }
        
        // Crear carpetas de storage
        $storageDirs = [
            '../storage/uploads/' . date('Y'),
            '../storage/uploads/' . date('Y') . '/' . date('m'),
            '../storage/thumbs/' . date('Y'),
            '../storage/thumbs/' . date('Y') . '/' . date('m')
        ];
        
        foreach ($storageDirs as $dir) {
            $realPath = realpath(dirname(__FILE__)) . '/' . $dir;
            if (!is_dir($realPath)) {
                mkdir($realPath, 0755, true);
                echo "<p>✅ Creada carpeta: $dir</p>";
            }
        }
        
        echo "<hr>";
        echo "<h2>🎉 ¡Migración completada!</h2>";
        echo "<p><a href='minimal.php'>Ir a la aplicación</a></p>";
        echo "<p><a href='../'>Ir al inicio</a></p>";
        
    } else {
        echo "<p>❌ Archivo de migración no encontrado</p>";
    }
    
} catch (Exception $e) {
    echo "<h2>❌ Error durante la migración</h2>";
    echo "<p>Error: " . $e->getMessage() . "</p>";
    echo "<p><strong>Solución:</strong></p>";
    echo "<ol>";
    echo "<li>Primero configura tus credenciales en <code>config/database.server.php</code></li>";
    echo "<li>Luego ejecuta <a href='test_connection.php'>test_connection.php</a> para verificar</li>";
    echo "<li>Finalmente vuelve a ejecutar esta migración</li>";
    echo "</ol>";
}

echo "</body></html>";
?>
