<?php
require_once __DIR__ . '/auth.php';
$usuario_sesion = usuario_actual();
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>APPCC Digital</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <nav class="navbar navbar-expand navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand" href="/appcc/public/equipos/index.php">APPCC Digital</a>

            <?php if ($usuario_sesion): ?>
                <ul class="navbar-nav me-auto">
                    <li class="nav-item"><a class="nav-link" href="/appcc/public/equipos/index.php">Equipos</a></li>
                    <li class="nav-item"><a class="nav-link" href="/appcc/public/registros/index.php">Registros</a></li>
                </ul>

                <span class="navbar-text me-3">
                    <?= htmlspecialchars($usuario_sesion['nombre']) ?>
                    <span class="badge text-bg-secondary"><?= htmlspecialchars($usuario_sesion['rol']) ?></span>
                </span>

                <form action="/appcc/public/logout.php" method="post" class="d-inline">
                    <button type="submit" class="btn btn-sm btn-outline-light">Cerrar sesión</button>
                </form>
            <?php endif; ?>
        </div>
    </nav>
    <main class="container">