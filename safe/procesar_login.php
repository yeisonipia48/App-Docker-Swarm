<?php
require_once __DIR__ . '/session.php';
start_secure_session();

require_once __DIR__ . '/helper.php';
require_once __DIR__ . '/api_client.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit();
}

verify_csrf('index.php');

$usuario = trim((string) ($_POST['usuario'] ?? ''));
$password = (string) ($_POST['password'] ?? '');

if ($usuario === '' || $password === '') {
    $_SESSION['login_error'] = 1;
    header('Location: index.php');
    exit();
}

$result = api_post('/auth/login', [
    'usuario' => $usuario,
    'password' => $password,
]);

if (!$result['ok']) {
    if ($result['status'] === 429) {
        $_SESSION['login_rate_error'] = 1;
    } else {
        $_SESSION['login_error'] = 1;
    }
    header('Location: index.php');
    exit();
}

$datos = $result['data'];
$rol = strtolower(trim((string) ($datos['rol'] ?? '')));

if (!in_array($rol, ['administrador', 'vigilante', 'residente', 'propietario'], true)) {
    $_SESSION['login_error'] = 1;
    header('Location: index.php');
    exit();
}

session_regenerate_id(true);

$_SESSION['usuario'] = (string) ($datos['usuario'] ?? '');
$_SESSION['id_usuario'] = (int) ($datos['id_usuario'] ?? 0);
$_SESSION['id_rol'] = (int) ($datos['id_rol'] ?? 0);
$_SESSION['rol'] = (string) ($datos['rol'] ?? '');
$_SESSION['nombres'] = (string) ($datos['nombres'] ?? '');
$_SESSION['apellidos'] = (string) ($datos['apellidos'] ?? '');
$_SESSION['email'] = (string) ($datos['email'] ?? '');
$_SESSION['last_activity'] = time();
$_SESSION['created_at'] = time();

unset($_SESSION['csrf_token']);

header('Location: ' . panel_home());
exit();
