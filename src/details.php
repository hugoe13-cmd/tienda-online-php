<?php

require_once '/home/app/vendor/autoload.php';
require_once __DIR__ . '/config/Config.php';
require_once __DIR__ . '/services/ProductosService.php';
require_once __DIR__ . '/services/SessionService.php';

use config\Config;
use services\ProductosService;
use services\SessionService;

//Primero inicializamos la sesión
$session = SessionService::getInstance();

//PROTEGER LA PÁGINA
if (!$session->isLoggedIn()) {
    header('Location: login.php');
    exit;
}

//Conectamos a la base de datos
$config = Config::getInstance();
$pdo = $config->getDb();
$productosService = new ProductosService($pdo);

//Obtenemos el producto
$id = $_GET['id'] ?? null;
$producto = $productosService->findById($id);

//Comprobamos si existe
if (!$producto) {
    require_once __DIR__ . '/header.php';
    echo '<div class="alert alert-danger">Producto no encontrado.</div>';
    require_once __DIR__ . '/footer.php';
    exit;
}

//Incluimos el header solo si todo va bien
require_once __DIR__ . '/header.php';
?>

<h1>Detalles del producto</h1>

<table class="table table-bordered">
  <tr><th>ID</th><td><?= $producto->id ?></td></tr>
  <tr><th>Marca</th><td><?= htmlspecialchars($producto->marca) ?></td></tr>
  <tr><th>Modelo</th><td><?= htmlspecialchars($producto->modelo) ?></td></tr>
  <tr><th>Descripción</th><td><?= htmlspecialchars($producto->descripcion) ?></td></tr>
  <tr><th>Precio</th><td><?= number_format($producto->precio, 2) ?> €</td></tr>
  <tr><th>Stock</th><td><?= $producto->stock ?></td></tr>
  <tr><th>Categoría</th><td><?= htmlspecialchars($producto->categoriaNombre ?? '-') ?></td></tr>
  <tr><th>Imagen</th><td><img src="<?= $producto->imagen ?>" width="150"></td></tr>
</table>

<a href="index.php" class="btn btn-secondary">Volver</a>

<?php if ($session->isAdmin()): ?>
  <a href="update.php?id=<?= $producto->id ?>" class="btn btn-warning">Editar</a>
  <a href="update-image.php?id=<?= $producto->id ?>" class="btn btn-primary">Cambiar imagen</a>
  <a href="delete.php?id=<?= $producto->id ?>" class="btn btn-danger" onclick="return confirm('¿Seguro que deseas eliminar este producto?')">Eliminar</a>
<?php endif; ?>

<?php require_once __DIR__ . '/footer.php'; ?>
