<?php
require __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../includes/auth.php';
requerir_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$id     = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
$activo = filter_input(INPUT_POST, 'activo', FILTER_VALIDATE_INT);

if (!$id || !in_array($activo, [0, 1], true)) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare('UPDATE equipos SET activo = :activo WHERE id = :id');
$stmt->execute([
    ':activo' => $activo,
    ':id'     => $id,
]);

header('Location: index.php?cambio=' . ($activo === 1 ? 'activado' : 'desactivado'));
exit;