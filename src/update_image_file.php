<?php
require_once '/home/app/vendor/autoload.php';
require_once __DIR__ . '/config/Config.php';
require_once __DIR__ . '/services/ProductosService.php';
require_once __DIR__ . '/services/SessionService.php';

use config\Config;
use services\ProductosService;
use services\SessionService;

// Sesión obligatoria para admin
$session = SessionService::getInstance();
if (!$session->isLoggedIn() || !$session->isAdmin()) {
    header('Location: login.php');
    exit;
}

// Conexión y servicios
$config = Config::getInstance();
$pdo = $config->getDb();
$productosService = new ProductosService($pdo);

// Procesar imagen
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['imagen'])) {
    $id = $_POST['id'] ?? null;
    $file = $_FILES['imagen'];

    if ($file['error'] === UPLOAD_ERR_OK) {
        $uploadsDir = __DIR__ . '/uploads/';
        $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
        $newName = uniqid('prod_') . '.' . $ext;
        $destination = $uploadsDir . $newName;

        if (move_uploaded_file($file['tmp_name'], $destination)) {
            $relativePath = 'uploads/' . $newName;
            $productosService->updateImage($id, $relativePath);
            header("Location: details.php?id=$id");
            exit;
        } else {
            $error = "Error al mover el archivo al directorio de destino.";
        }
    } else {
        $error = "Error al subir la imagen (código: " . $file['error'] . ")";
    }
} else {
    $error = "Solicitud inválida.";
}

require_once __DIR__ . '/header.php';
echo "<div class='alert alert-danger'>$error</div>";
require_once __DIR__ . '/footer.php';
