<?php
namespace config;

use Dotenv\Dotenv;
use PDO;
use PDOException;

class Config
{
    private static $instance = null;
    private $db;

    private function __construct()
    {
        // Carga las variables del archivo .env (que está en /home/app o /var/www/html)
        $dotenv = Dotenv::createImmutable('/home/app');
        $dotenv->load();

        $host = $_ENV['POSTGRES_HOST'] ?? 'postgres-db';
        $port = $_ENV['POSTGRES_PORT'] ?? '5432';
        $dbname = $_ENV['POSTGRES_DB'] ?? 'tienda-db';
        $user = $_ENV['POSTGRES_USER'] ?? 'admin';
        $password = $_ENV['POSTGRES_PASSWORD'] ?? 'pass123';

        try {
            $this->db = new PDO("pgsql:host=$host;port=$port;dbname=$dbname", $user, $password);
            $this->db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            die("❌ Error de conexión a la base de datos: " . $e->getMessage());
        }
    }

    public static function getInstance(): Config
    {
        if (!self::$instance) {
            self::$instance = new Config();
        }
        return self::$instance;
    }

    public function getDb(): PDO
    {
        return $this->db;
    }
}
