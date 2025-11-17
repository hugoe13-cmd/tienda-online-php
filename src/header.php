<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Tienda Online - CRUD Productos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
        <div class="container-fluid">
            <a class="navbar-brand" href="index.php">Tienda Online</a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item"><a class="nav-link" href="index.php">Inicio</a></li>
                    <?php if ($session->isAdmin()): ?>
                        <li class="nav-item"><a class="nav-link" href="create.php">Nuevo Producto</a></li>
                    <?php endif; ?>
                </ul>
                <ul class="navbar-nav">
                    <?php
                    require_once __DIR__ . '/services/SessionService.php';
                    use services\SessionService;
                    $session = SessionService::getInstance();
                    if ($session->isLoggedIn()):
                    ?>
                    <li class="nav-item"><span class="nav-link"><?= htmlspecialchars($session->getUser()['username']) ?></span></li>
                    <li class="nav-item"><a class="nav-link" href="logout.php">Cerrar sesión</a></li>
                    <?php else: ?>
                    <li class="nav-item"><a class="nav-link" href="login.php">Iniciar sesión</a></li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>
    <div class="container">
