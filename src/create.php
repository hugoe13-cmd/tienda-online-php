<?php
require_once '/home/app/vendor/autoload.php';
require_once __DIR__ . '/config/Config.php';
require_once __DIR__ . '/services/ProductosService.php';
require_once __DIR__ . '/services/CategoriasService.php';
require_once __DIR__ . '/services/SessionService.php';

use config\Config;
use models\Producto;
use services\ProductosService;
use services\CategoriasService;
use services\SessionService;

//Inicializamos sesión antes del header
$session = SessionService::getInstance();

if (!$session->isLoggedIn() || !$session->isAdmin()) {
    header('Location: login.php');
    exit;
}

//Conexión a BD y servicios
$config = Config::getInstance();
$pdo = $config->getDb();
$productosService = new ProductosService($pdo);
$categoriasService = new CategoriasService($pdo);
$categorias = $categoriasService->findAll();

//Variable para guardar mensajes
$message = null;
$messageClass = '';

//Lógica de creación
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $producto = new Producto(
        null,
        null,
        $_POST['marca'] ?? '',
        $_POST['modelo'] ?? '',
        $_POST['descripcion'] ?? '',
        (float)($_POST['precio'] ?? 0),
        (int)($_POST['stock'] ?? 0),
        'https://via.placeholder.com/150',
        $_POST['categoria_id'] ?? null
    );

    if ($productosService->save($producto)) {
        $message = 'Producto creado correctamente.';
        $messageClass = 'success';
    } else {
        $message = 'Error al crear el producto.';
        $messageClass = 'danger';
    }
}

//Header después de la lógica principal
require_once __DIR__ . '/header.php';
?>

<h1>Nuevo producto</h1>

<?php if ($message): ?>
  <div class="alert alert-<?= $messageClass ?> text-center"><?= htmlspecialchars($message) ?></div>
<?php endif; ?>

<form method="POST" class="mt-3">
  <div class="mb-3">
    <label class="form-label">Marca</label>
    <input type="text" name="marca" class="form-control" required>
  </div>
  <div class="mb-3">
    <label class="form-label">Modelo</label>
    <input type="text" name="modelo" class="form-control" required>
  </div>
  <div class="mb-3">
    <label class="form-label">Descripción</label>
    <textarea name="descripcion" class="form-control" rows="3"></textarea>
  </div>
  <div class="mb-3">
    <label class="form-label">Precio (€)</label>
    <input type="number" step="0.01" name="precio" class="form-control" required>
  </div>
  <div class="mb-3">
    <label class="form-label">Stock</label>
    <input type="number" name="stock" class="form-control" required>
  </div>
  <div class="mb-3">
    <label class="form-label">Categoría</label>
    <select name="categoria_id" class="form-select">
      <?php foreach ($categorias as $cat): ?>
        <option value="<?= $cat->id ?>"><?= htmlspecialchars($cat->nombre) ?></option>
      <?php endforeach; ?>
    </select>
  </div>
  <a href="index.php" class="btn btn-secondary">Volver</a>
  <button class="btn btn-success">Guardar producto</button>
</form>

<?php require_once __DIR__ . '/footer.php'; ?>
