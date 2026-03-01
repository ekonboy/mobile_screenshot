<?php
class DatabaseConfig {
    private static $instance = null;
    private $connection;
    
    // CONFIGURACIÓN SERVIDOR - AJUSTAR ESTOS VALORES
    private $host = 'localhost';
    private $dbname = 'PON_AQUI_TU_DBNAME';
    private $username = 'PON_AQUI_TU_USUARIO';
    private $password = 'PON_AQUI_TU_PASSWORD';
    private $charset = 'utf8mb4';
    
    private function __construct() {
        // Try different connection methods for server environment
        $connectionMethods = [
            [
                'dsn' => "mysql:host={$this->host};dbname={$this->dbname};charset={$this->charset}",
                'desc' => 'MySQL con base de datos'
            ],
            [
                'dsn' => "mysql:host={$this->host};charset={$this->charset}",
                'desc' => 'MySQL sin base de datos (crear después)'
            ],
            [
                'dsn' => "mysql:host=127.0.0.1;dbname={$this->dbname};charset={$this->charset}",
                'desc' => 'MySQL 127.0.0.1'
            ],
            [
                'dsn' => "mysql:host=localhost;dbname={$this->dbname};charset={$this->charset}",
                'desc' => 'MySQL localhost'
            ]
        ];
        
        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
            PDO::MYSQL_ATTR_USE_BUFFERED_QUERY => true,
        ];
        
        foreach ($connectionMethods as $method) {
            try {
                $password = $method['password'] ?? $this->password;
                $this->connection = new PDO($method['dsn'], $this->username, $password, $options);
                
                // Create database if not exists (when connecting without DB)
                if (!strpos($method['dsn'], 'dbname=')) {
                    $this->connection->exec("CREATE DATABASE IF NOT EXISTS `{$this->dbname}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
                    $this->connection->exec("USE `{$this->dbname}`");
                }
                
                return; // Success, exit the loop
                
            } catch (PDOException $e) {
                error_log("Connection method failed: " . $method['desc'] . " - " . $e->getMessage());
                continue;
            }
        }
        
        throw new PDOException("No se pudo conectar a MySQL. Revisa: 1) Credenciales en config/database.server.php, 2) Que MySQL esté activo, 3) Base de datos 'mobilescreenshot' existente");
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
