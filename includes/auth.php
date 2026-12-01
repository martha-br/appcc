<?php
$https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
    || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');

if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.use_strict_mode', '1');
    session_name('appcc_sesion');
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/appcc/',
        'secure'   => $https,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

function usuario_actual(): ?array
{
    return $_SESSION['usuario'] ?? null;
}

function requerir_login(): void
{
    if (usuario_actual() === null) {
        header('Location: /appcc/public/login.php');
        exit;
    }
}
