<?php
// Script de configuración para el servidor
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<!DOCTYPE html><html><head><title>Setup Servidor</title></head><body>";
echo "<h1>⚙️ Configuración MySQL - Servidor</h1>";

echo "<h2>🔍 Paso 1: Encuentra tus credenciales MySQL</h2>";
echo "<p>Busca en tu panel de hosting (cPanel, Plesk, etc.):</p>";
echo "<ul>";
echo "<li><strong>Usuario MySQL:</strong> Algo como TU_USUARIO_MYSQL</li>";
echo "<li><strong>Contraseña:</strong> La que generaste al crear la base de datos</li>";
echo "<li><strong>Host:</strong> Generalmente 'localhost'</li>";
echo "<li><strong>Base de datos:</strong> mobilescreenshot (o la que creaste)</li>";
echo "</ul>";

echo "<h2>📝 Paso 2: Edita el archivo de configuración</h2>";
echo "<p>En el archivo <code>config/database.server.php</code> ajusta estos valores:</p>";
echo "<pre>";
echo 'private $host = \'localhost\';           // o IP del servidor MySQL
private $dbname = \'mobilescreenshot\';  // nombre de la base de datos
private $username = \'TU_USUARIO_MYSQL\'; // tu usuario MySQL
private $password = \'TU_PASSWORD\';     // tu contraseña MySQL';
echo "</pre>";

echo "<h2>🗄️ Paso 3: Crea la base de datos si no existe</h2>";
echo "<p>Usa phpMyAdmin o el panel de control para crear la base de datos:</p>";
echo "<ul>";
echo "<li>Nombre: <strong>mobilescreenshot</strong></li>";
echo "<li>Collation: <strong>utf8mb4_unicode_ci</strong></li>";
echo "</ul>";

echo "<h2>🚀 Paso 4: Ejecuta la migración</h2>";
echo "<p>Una vez configurado, ejecuta:</p>";
echo "<a href='migrate.php'>Ejecutar Migración SQL</a>";

echo "<h2>🧪 Paso 5: Test de conexión</h2>";
echo "<a href='test_connection.php'>Probar Conexión MySQL</a>";

echo "<hr>";
echo "<h2>📋 Información del servidor actual</h2>";

echo "<h3>Variables detectadas:</h3>";
echo "Document Root: " . ($_SERVER['DOCUMENT_ROOT'] ?? 'No definido') . "<br>";
echo "HTTP Host: " . ($_SERVER['HTTP_HOST'] ?? 'No definido') . "<br>";
echo "Server Name: " . ($_SERVER['SERVER_NAME'] ?? 'No definido') . "<br>";

echo "<h3>Extensiones PHP:</h3>";
echo "PDO: " . (extension_loaded('pdo') ? '✅' : '❌') . "<br>";
echo "PDO MySQL: " . (extension_loaded('pdo_mysql') ? '✅' : '❌') . "<br>";
echo "GD: " . (extension_loaded('gd') ? '✅' : '❌') . "<br>";

echo "<h3>Configuración PHP:</h3>";
echo "Memory Limit: " . ini_get('memory_limit') . "<br>";
echo "Max Execution Time: " . ini_get('max_execution_time') . "<br>";
echo "Upload Max Filesize: " . ini_get('upload_max_filesize') . "<br>";

echo "</body></html>";
?>
