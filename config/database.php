<?php
class DatabaseConfig {
    private static $instance = null;
    private $connection;
    
    private $charset = 'utf8mb4';
    
    private function __construct() {
        // Detectar entorno: servidor o local
        $httpHost = $_SERVER['HTTP_HOST'] ?? '';
        $isServer = strpos($httpHost, 'infinit8.es') !== false;
        
        if ($isServer) {
            // SERVIDOR
            $host = 'localhost';
            $dbname = 'PON_AQUI_TU_DBNAME';
            $username = 'PON_AQUI_TU_USUARIO';
            $password = 'PON_AQUI_TU_PASSWORD';
        } else {
            // LOCAL (XAMPP) - probar varias configuraciones
            $host = 'localhost';
            $dbname = 'mobilescreenshot';
            $username = 'root';
            $password = '';
            
            // Intentar con contraseña vacía primero, luego con 'root'
            $passwords = ['', 'root'];
            $connected = false;
            
            foreach ($passwords as $pass) {
                try {
                    $dsn = "mysql:host={$host};dbname={$dbname};charset={$this->charset}";
                    $options = [
                        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                        PDO::ATTR_EMULATE_PREPARES => false,
                        PDO::MYSQL_ATTR_USE_BUFFERED_QUERY => true,
                    ];
                    $this->connection = new PDO($dsn, $username, $pass, $options);
                    $connected = true;
                    break;
                } catch (PDOException $e) {
                    continue;
                }
            }
            
            if ($connected) {
                return;
            }
            
            throw new PDOException("No se pudo conectar a MySQL local. Verifica que XAMPP esté ejecutándose.");
        }
        
        // Conexión para servidor
        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
            PDO::MYSQL_ATTR_USE_BUFFERED_QUERY => true,
        ];
        
        try {
            $dsn = "mysql:host={$host};dbname={$dbname};charset={$this->charset}";
            $this->connection = new PDO($dsn, $username, $password, $options);
        } catch (PDOException $e) {
            throw new PDOException("No se pudo conectar a MySQL. Host: {$host}, DB: {$dbname}, User: {$username}. Error: " . $e->getMessage());
        }
    }
    
    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    public function getConnection() {
        return $this->connection;
    }
}
