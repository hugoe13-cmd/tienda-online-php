<?php
require_once '/home/app/vendor/autoload.php';
require_once __DIR__ . '/config/Config.php';
require_once __DIR__ . '/services/ProductosService.php';
require_once __DIR__ . '/services/SessionService.php';
require_once __DIR__ . '/models/Producto.php';

use config\Config;
use services\ProductosService;
use services\SessionService;

// Iniciar sesión antes del header
$session = SessionService::getInstance();

if (!$session->isLoggedIn() || !$session->isAdmin()) {
    header('Location: login.php');
    exit;
}

// Conexión y servicios
$config = Config::getInstance();
$pdo = $config->getDb();
$productosService = new ProductosService($pdo);

// Obtener producto
$id = $_GET['id'] ?? null;
$producto = $productosService->findById($id);

if (!$producto) {
    require_once __DIR__ . '/header.php';
    echo '<div class="alert alert-danger">Producto no encontrado.</div>';
    require_once __DIR__ . '/footer.php';
    exit;
}

// Header
require_once __DIR__ . '/header.php';
?>

<h1>Actualizar imagen del producto</h1>

<div class="mb-4">
  <p><strong>Producto:</strong> <?= htmlspecialchars($producto->marca . ' ' . $producto->modelo) ?></p>
  <img src="<?= $producto->imagen ?>" width="200" class="img-thumbnail mb-3">
</div>

<form action="update_image_file.php" method="POST" enctype="multipart/form-data">
  <input type="hidden" name="id" value="<?= $producto->id ?>">
  <div class="mb-3">
    <label class="form-label">Seleccionar nueva imagen</label>
    <input type="file" name="imagen" class="form-control" accept="image/*" required>
  </div>
  <button class="btn btn-success">Subir imagen</button>
  <a href="index.php" class="btn btn-secondary">Cancelar</a>
</form>

<?php require_once __DIR__ . '/footer.php'; ?>
