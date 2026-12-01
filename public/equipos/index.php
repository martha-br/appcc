<?php
require __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../includes/auth.php';
requerir_login();

$stmt = $pdo->query(
    'SELECT id, nombre, ubicacion, temp_min, temp_max, activo
    FROM equipos
    ORDER BY activo DESC, nombre'
);
$equipos = $stmt->fetchAll();

$cambio = $_GET['cambio'] ?? '';

require __DIR__ . '/../../includes/header.php';
?>

<h1 class="h3 mb-3">Equipos</h1>

<?php if (isset($_GET['eliminado'])): ?>
    <div class="alert alert-success">Equipo eliminado correctamente.</div>
<?php endif; ?>

<?php if ($cambio === 'activado'): ?>
    <div class="alert alert-success">Equipo activado correctamente.</div>
<?php elseif ($cambio === 'desactivado'): ?>
    <div class="alert alert-success">Equipo desactivado. Su historial se conserva.</div>
<?php endif; ?>

<a href="crear.php" class="btn btn-primary mb-3">Nuevo equipo</a>

<?php if (!$equipos): ?>
    <div class="alert alert-info">Todavía no hay equipos registrados.</div>
<?php else: ?>
    <table class="table table-striped">
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Ubicación</th>
                <th>Temp. mínima (°C)</th>
                <th>Temp. máxima (°C)</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($equipos as $equipo): ?>
                <tr class="<?= $equipo['activo'] ? '' : 'table-secondary text-muted' ?>">
                    <td><?= htmlspecialchars($equipo['nombre']) ?></td>
                    <td><?= htmlspecialchars($equipo['ubicacion'] ?? '') ?></td>
                    <td><?= $equipo['temp_min'] ?></td>
                    <td><?= $equipo['temp_max'] ?></td>
                    <td>
                        <?php if ($equipo['activo']): ?>
                            <span class="badge text-bg-success">Activo</span>
                        <?php else: ?>
                            <span class="badge text-bg-secondary">Inactivo</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <a href="editar.php?id=<?= (int)$equipo['id'] ?>" class="btn btn-sm btn-outline-primary">Editar</a>

                        <form action="cambiar_estado.php" method="post" class="d-inline">
                            <input type="hidden" name="id" value="<?= (int)$equipo['id'] ?>">
                            <input type="hidden" name="activo" value="<?= $equipo['activo'] ? 0 : 1 ?>">
                            <button type="submit" class="btn btn-sm btn-outline-secondary">
                                <?= $equipo['activo'] ? 'Desactivar' : 'Activar' ?>
                            </button>
                        </form>

                        <form action="eliminar.php" method="post" class="d-inline"
                            onsubmit="return confirm('¿Seguro que quieres eliminar este equipo?');">
                            <input type="hidden" name="id" value="<?= (int)$equipo['id'] ?>">
                            <button type="submit" class="btn btn-sm btn-outline-danger">Eliminar</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

<?php require __DIR__ . '/../../includes/footer.php'; ?>