<?php
require_once '/home/app/vendor/autoload.php';
require_once __DIR__ . '/config/Config.php';
require_once __DIR__ . '/services/ProductosService.php';
require_once __DIR__ . '/services/CategoriasService.php';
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

//Conectamos a la BD y preparamos servicios
$config = Config::getInstance();
$productosService = new ProductosService($config->getDb());

//Obtenemos datos
$search = $_GET['search'] ?? null;
$productos = $productosService->findAllWithCategoryName($search);

//Y AHORA sí incluimos el header (ya con $session disponible)
require_once __DIR__ . '/header.php';
?>

<h1 class="mb-4">Catálogo de productos</h1>

<form method="GET" class="mb-4">
  <div class="input-group">
    <input type="text" name="search" class="form-control" placeholder="Buscar por marca o modelo" value="<?= htmlspecialchars($search ?? '') ?>">
    <button class="btn btn-primary">Buscar</button>
  </div>
</form>

<?php if (empty($productos)): ?>
  <div class="alert alert-warning">No hay productos para mostrar.</div>
<?php else: ?>
<table class="table table-striped">
  <thead>
    <tr>
      <th>ID</th>
      <th>Marca</th>
      <th>Modelo</th>
      <th>Precio</th>
      <th>Categoría</th>
      <th>Imagen</th>
      <th>Acciones</th>
    </tr>
  </thead>
  <tbody>
  <?php foreach ($productos as $p): ?>
    <tr>
      <td><?= $p->id ?></td>
      <td><?= htmlspecialchars($p->marca) ?></td>
      <td><?= htmlspecialchars($p->modelo) ?></td>
      <td><?= number_format($p->precio, 2) ?> €</td>
      <td><?= htmlspecialchars($p->categoriaNombre ?? '-') ?></td>
      <td><img src="<?= $p->imagen ?>" width="60"></td>
      <td>
        <a href="details.php?id=<?= $p->id ?>" class="btn btn-sm btn-info">Ver</a>
        <?php if ($session->isAdmin()): ?>
            <a href="update.php?id=<?= $p->id ?>" class="btn btn-sm btn-warning">Editar</a> 
            <a href="update-image.php?id=<?= $p->id ?>" class="btn btn-primary">Cambiar imagen</a>       
            <a href="delete.php?id=<?= $p->id ?>" class="btn btn-sm btn-danger" onclick="return confirm('¿Seguro que deseas eliminar este producto?')">Eliminar</a>
        <?php endif; ?>
      </td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
<?php endif; ?>

<?php if ($session->isAdmin()): ?>
  <div class="text-center mt-4 mb-5">
      <a href="create.php" class="btn btn-success btn-lg">Crear nuevo producto</a>
  </div>
<?php endif; ?>

<?php require_once __DIR__ . '/footer.php'; ?>

