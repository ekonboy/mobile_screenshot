<?php
// Test de conexión MySQL para servidor
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<!DOCTYPE html><html><head><title>Test Conexión MySQL</title></head><body>";
echo "<h1>🔌 Test de Conexión MySQL</h1>";

// Test con diferentes configuraciones
$configs = [
    [
        'host' => 'localhost',
        'dbname' => 'mobilescreenshot',
        'username' => 'PON_AQUI_TU_USUARIO',
        'password' => '', // Ajustar
        'desc' => 'Configuración estándar servidor'
    ],
    [
        'host' => 'localhost',
        'dbname' => 'mobilescreenshot',
        'username' => 'root',
        'password' => '',
        'desc' => 'Configuración por defecto'
    ],
    [
        'host' => '127.0.0.1',
        'dbname' => 'mobilescreenshot',
        'username' => 'PON_AQUI_TU_USUARIO',
        'password' => '',
        'desc' => 'Configuración IP local'
    ]
];

echo "<h2>🧪 Probando configuraciones...</h2>";

foreach ($configs as $config) {
    echo "<h3>Probando: {$config['desc']}</h3>";
    echo "Host: {$config['host']}<br>";
    echo "Database: {$config['dbname']}<br>";
    echo "Username: {$config['username']}<br>";
    
    try {
        $dsn = "mysql:host={$config['host']};dbname={$config['dbname']};charset=utf8mb4";
        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ];
        
        $pdo = new PDO($dsn, $config['username'], $config['password'], $options);
        echo "<span style='color: green;'>✅ CONEXIÓN EXITOSA</span><br>";
        
        // Verificar tablas
        $tables = $pdo->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
        echo "Tablas: " . implode(', ', $tables) . "<br>";
        
        // Test básico
        $result = $pdo->query("SELECT 1 as test")->fetch();
        echo "Test query: {$result['test']}<br>";
        
    } catch (PDOException $e) {
        echo "<span style='color: red;'>❌ ERROR: " . $e->getMessage() . "</span><br>";
    }
    
    echo "<hr>";
}

echo "<h2>🔧 Ayuda para configurar</h2>";
echo "<p><strong>Si ninguna funciona:</strong></p>";
echo "<ol>";
echo "<li>Revisa tu panel de control (cPanel/Plesk)</li>";
echo "<li>Busca 'Bases de Datos MySQL' o similar</li>";
echo "<li>Crea una base de datos llamada 'mobilescreenshot'</li>";
echo "<li>Crea un usuario MySQL con contraseña</li>";
echo "<li>Asigna el usuario a la base de datos con todos los permisos</li>";
echo "<li>Usa esos datos en config/database.server.php</li>";
echo "</ol>";

echo "<h2>📝 Formulario de prueba</h2>";
echo "<form method='post'>";
echo "<label>Host: <input type='text' name='host' value='localhost'></label><br><br>";
echo "<label>Database: <input type='text' name='dbname' value='mobilescreenshot'></label><br><br>";
echo "<label>Username: <input type='text' name='username' placeholder='tu_usuario_mysql'></label><br><br>";
echo "<label>Password: <input type='password' name='password' placeholder='tu_contraseña'></label><br><br>";
echo "<input type='submit' value='Probar Conexión'>";
echo "</form>";

if ($_POST) {
    echo "<h3>🧪 Resultado de tu configuración:</h3>";
    try {
        $dsn = "mysql:host={$_POST['host']};dbname={$_POST['dbname']};charset=utf8mb4";
        $pdo = new PDO($dsn, $_POST['username'], $_POST['password'], [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
        ]);
        echo "<span style='color: green;'>✅ CONEXIÓN EXITOSA</span><br>";
        echo "<p>¡Usa estos datos en config/database.server.php!</p>";
    } catch (PDOException $e) {
        echo "<span style='color: red;'>❌ ERROR: " . $e->getMessage() . "</span><br>";
    }
}

echo "</body></html>";
?>
