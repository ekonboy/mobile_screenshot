<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>Test de conexion MySQL</h1>";

$host = 'localhost';
$dbname = 'PON_AQUI_TU_DBNAME';
$username = 'PON_AQUI_TU_USUARIO';
$password = 'PON_AQUI_TU_PASSWORD';

echo "<p><strong>Host:</strong> $host</p>";
echo "<p><strong>DB:</strong> $dbname</p>";
echo "<p><strong>User:</strong> $username</p>";
echo "<p><strong>Pass:</strong> " . substr($password, 0, 5) . "..." . substr($password, -5) . " (" . strlen($password) . " chars)</p>";

try {
    $dsn = "mysql:host=$host;dbname=$dbname;charset=utf8mb4";
    $pdo = new PDO($dsn, $username, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);
    echo "<p style='color:green;'><strong>CONEXION EXITOSA!</strong></p>";
    
    $tables = $pdo->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
    echo "<p><strong>Tablas:</strong> " . (count($tables) > 0 ? implode(', ', $tables) : 'Ninguna (importa el SQL)') . "</p>";
    
} catch (PDOException $e) {
    echo "<p style='color:red;'><strong>ERROR:</strong> " . $e->getMessage() . "</p>";
    echo "<h2>Posibles soluciones:</h2>";
    echo "<ol>";
    echo "<li>Verifica que el usuario <code>$username</code> existe en tu panel de hosting</li>";
    echo "<li>Verifica que el usuario tiene permisos sobre la base de datos <code>$dbname</code></li>";
    echo "<li>Regenera la contraseña del usuario en el panel de hosting</li>";
    echo "<li>Asegúrate de asignar TODOS los privilegios al usuario sobre la base de datos</li>";
    echo "</ol>";
}
?>
