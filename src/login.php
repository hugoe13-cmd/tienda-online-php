<?php
require_once '/home/app/vendor/autoload.php';
require_once __DIR__ . '/config/Config.php';
require_once __DIR__ . '/services/UsersService.php';
require_once __DIR__ . '/services/SessionService.php';

use config\Config;
use services\UsersService;
use services\SessionService;

$config = Config::getInstance();
$pdo = $config->getDb();

$usersService = new UsersService($pdo);
$usersService->createAdminIfNotExists();
$usersService->createDefaultUserIfNotExists();
$session = SessionService::getInstance();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $user = $usersService->findByUsername($username);

    if ($user && password_verify($password, $user->password)) {
        $session->login($user);
        header('Location: index.php');
        exit;
    } else {
        $error = 'Usuario o contraseña incorrectos.';
    }
}

//Incluimos el header después de toda la lógica de PHP
require_once __DIR__ . '/header.php';
?>

<?php if (isset($error)): ?>
  <div class="alert alert-danger"><?= $error ?></div>
<?php endif; ?>

<h1>Iniciar sesión</h1>
<form method="POST" class="w-50">
  <div class="mb-3">
    <label>Usuario</label>
    <input type="text" name="username" class="form-control" required>
  </div>
  <div class="mb-3">
    <label>Contraseña</label>
    <input type="password" name="password" class="form-control" required>
  </div>
  <button class="btn btn-primary">Entrar</button>
</form>

<?php require_once __DIR__ . '/footer.php'; ?>
