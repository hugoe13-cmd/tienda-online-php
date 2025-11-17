<?php
require_once '/home/app/vendor/autoload.php';
require_once __DIR__ . '/config/Config.php';
require_once __DIR__ . '/services/ProductosService.php';
require_once __DIR__ . '/services/CategoriasService.php';
require_once __DIR__ . '/services/SessionService.php';
require_once __DIR__ . '/models/Producto.php';

use config\Config;
use models\Producto;
use services\ProductosService;
use services\CategoriasService;
use services\SessionService;

//Sesión antes del header
$session = SessionService::getInstance();

if (!$session->isLoggedIn() || !$session->isAdmin()) {
    header('Location: login.php');
    exit;
}

//BD y servicios
$config = Config::getInstance();
$pdo = $config->getDb();
$productosService = new ProductosService($pdo);
$categoriasService = new CategoriasService($pdo);

//Obtener producto
$id = $_GET['id'] ?? null;
$producto = $productosService->findById($id);

if (!$producto) {
    require_once __DIR__ . '/header.php';
    echo '<div class="alert alert-danger">Producto no encontrado.</div>';
    require_once __DIR__ . '/footer.php';
    exit;
}

//Mensaje
$message = null;
$messageClass = '';

//Procesar formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $producto->marca = $_POST['marca'] ?? $producto->marca;
    $producto->modelo = $_POST['modelo'] ?? $producto->modelo;
    $producto->descripcion = $_POST['descripcion'] ?? $producto->descripcion;
    $producto->precio = (float)($_POST['precio'] ?? $producto->precio);
    $producto->stock = (int)($_POST['stock'] ?? $producto->stock);
    $producto->categoriaId = $_POST['categoria_id'] ?? $producto->categoriaId;

    if ($productosService->update($producto)) {
        $message = 'Producto actualizado correctamente.';
        $messageClass = 'success';
        $producto = $productosService->findById($id);
    } else {
        $message = 'Error al actualizar el producto.';
        $messageClass = 'danger';
    }
}

//Categorías
$categorias = $categoriasService->findAll();

//Header ya con sesión disponible
require_once __DIR__ . '/header.php';
?>

<h1>Editar producto</h1>

<?php if ($message): ?>
  <div class="alert alert-<?= $messageClass ?> text-center"><?= htmlspecialchars($message) ?></div>
<?php endif; ?>

<form method="POST" class="mt-3">
  <div class="mb-3">
    <label class="form-label">Marca</label>
    <input type="text" name="marca" class="form-control" value="<?= htmlspecialchars($producto->marca) ?>" required>
  </div>

  <div class="mb-3">
    <label class="form-label">Modelo</label>
    <input type="text" name="modelo" class="form-control" value="<?= htmlspecialchars($producto->modelo) ?>" required>
  </div>

  <div class="mb-3">
    <label class="form-label">Descripción</label>
    <textarea name="descripcion" class="form-control" rows="3"><?= htmlspecialchars($producto->descripcion) ?></textarea>
  </div>

  <div class="mb-3">
    <label class="form-label">Precio (€)</label>
    <input type="number" step="0.01" name="precio" class="form-control" value="<?= htmlspecialchars($producto->precio) ?>" required>
  </div>

  <div class="mb-3">
    <label class="form-label">Stock</label>
    <input type="number" name="stock" class="form-control" value="<?= htmlspecialchars($producto->stock) ?>" required>
  </div>

  <div class="mb-3">
    <label class="form-label">Categoría</label>
    <select name="categoria_id" class="form-select">
      <?php foreach ($categorias as $cat): ?>
        <option value="<?= $cat->id ?>" <?= ($cat->id == $producto->categoriaId) ? 'selected' : '' ?>>
          <?= htmlspecialchars($cat->nombre) ?>
        </option>
      <?php endforeach; ?>
    </select>
  </div>

  <button class="btn btn-success">Guardar cambios</button>
  <a href="index.php" class="btn btn-secondary">Volver</a>
</form>

<?php require_once __DIR__ . '/footer.php'; ?>
