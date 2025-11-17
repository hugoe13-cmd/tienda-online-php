<?php
require_once '/home/app/vendor/autoload.php';
require_once '/home/app/src/config/Config.php';

use config\Config;

$config = Config::getInstance();
$db = $config->getDb();

$stmt = $db->query("SELECT NOW() AS fecha");
$row = $stmt->fetch(PDO::FETCH_ASSOC);

echo "✅ Conexión establecida correctamente.<br>";
echo "Hora del servidor PostgreSQL: " . $row['fecha'];
