<?php
require_once '/home/app/vendor/autoload.php';
require_once __DIR__ . '/config/Config.php';
require_once __DIR__ . '/services/ProductosService.php';
require_once __DIR__ . '/services/SessionService.php';

use config\Config;
use services\ProductosService;
use services\SessionService;

//Inicializar sesión ANTES del header
$session = SessionService::getInstance();

if (!$session->isLoggedIn() || !$session->isAdmin()) {
    header('Location: login.php');
    exit;
}

//Conexión a BD
$config = Config::getInstance();
$pdo = $config->getDb();
$productosService = new ProductosService($pdo);

//Buscar producto
$id = $_GET['id'] ?? null;
$producto = $productosService->findById($id);

require_once __DIR__ . '/header.php';

if (!$producto) {
    echo '<div class="alert alert-danger">Producto no encontrado.</div>';
    require_once __DIR__ . '/footer.php';
    exit;
}

//Procesar eliminación
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($productosService->deleteById($id)) {
        echo '<div class="alert alert-success">Producto eliminado correctamente.</div>';
        echo '<a href="index.php" class="btn btn-secondary mt-3">Volver</a>';
        require_once __DIR__ . '/footer.php';
        exit;
    } else {
        echo '<div class="alert alert-danger">Error al eliminar el producto.</div>';
    }
}
?>

<h1>Eliminar producto</h1>
<p>¿Seguro que deseas eliminar el producto <strong><?= htmlspecialchars($producto->marca . ' ' . $producto->modelo) ?></strong>?</p>

<form method="POST">
  <button class="btn btn-danger">Sí, eliminar</button>
  <a href="index.php" class="btn btn-secondary">Cancelar</a>
</form>

<?php require_once __DIR__ . '/footer.php'; ?>
