<?php
// Uso (desde la raíz del proyecto):
//   C:\xampp\php\php.exe scripts\crear_usuario.php

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('Este script solo se puede ejecutar desde la terminal.');
}

require __DIR__ . '/../config/db.php';

function preguntar(string $texto): string
{
    echo $texto;
    $respuesta = fgets(STDIN);
    return $respuesta === false ? '' : trim($respuesta);
}

$nombre   = preguntar('Nombre: ');
$email    = preguntar('Email: ');
$rol      = preguntar('Rol (operario / calidad / admin): ');
$password = preguntar('Contraseña (mínimo 8 caracteres): ');

$errores = [];

if ($nombre === '' || mb_strlen($nombre) > 100) {
    $errores[] = 'El nombre es obligatorio (máximo 100 caracteres).';
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 150) {
    $errores[] = 'El email no es válido.';
}
if (!in_array($rol, ['operario', 'calidad', 'admin'], true)) {
    $errores[] = 'El rol debe ser operario, calidad o admin.';
}
if (mb_strlen($password) < 8) {
    $errores[] = 'La contraseña debe tener al menos 8 caracteres.';
}

if ($errores) {
    foreach ($errores as $mensaje) {
        echo "- $mensaje\n";
    }
    exit(1);
}

$hash = password_hash($password, PASSWORD_DEFAULT);

try {
    $stmt = $pdo->prepare(
        'INSERT INTO usuarios (nombre, email, password_hash, rol)
        VALUES (:nombre, :email, :hash, :rol)'
    );
    $stmt->execute([
        ':nombre' => $nombre,
        ':email'  => $email,
        ':hash'   => $hash,
        ':rol'    => $rol,
    ]);
    echo "Usuario creado correctamente.\n";
} catch (PDOException $e) {
    if ((int)($e->errorInfo[1] ?? 0) === 1062) {
        echo "Ya existe un usuario con ese email.\n";
    } else {
        echo "No se ha podido crear el usuario.\n";
    }
    exit(1);
}