<?php
require_once __DIR__ . '/session.php';
start_secure_session();

require_once __DIR__ . '/helper.php';
require_once __DIR__ . '/api_client.php';

if (!isset($_SESSION['usuario']) || current_user_id() <= 0) {
    header('Location: index.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: mi_perfil.php');
    exit();
}

verify_csrf('mi_perfil.php');

$current = (string) ($_POST['current_password'] ?? '');
$new = (string) ($_POST['new_password'] ?? '');
$confirmation = (string) ($_POST['confirm_password'] ?? '');

if ($current === '' || $new === '') {
    $_SESSION['password_error'] = 'Completa la contraseña actual y la nueva.';
    header('Location: mi_perfil.php');
    exit();
}

if (strlen($new) < 8 || strlen($new) > 72) {
    $_SESSION['password_error'] = 'La nueva contraseña debe tener entre 8 y 72 caracteres.';
    header('Location: mi_perfil.php');
    exit();
}

if (!preg_match('/[A-Za-z]/', $new) || !preg_match('/\d/', $new)) {
    $_SESSION['password_error'] = 'La nueva contraseña debe incluir letras y números.';
    header('Location: mi_perfil.php');
    exit();
}

if ($new !== $confirmation) {
    $_SESSION['password_error'] = 'La nueva contraseña y su confirmación no coinciden.';
    header('Location: mi_perfil.php');
    exit();
}

$result = api_patch('/users/' . current_user_id() . '/password', [
    'current_password' => $current,
    'new_password' => $new,
]);

if ($result['ok']) {
    session_regenerate_id(true);
    $_SESSION['created_at'] = time();
    $_SESSION['last_activity'] = time();
    $_SESSION['password_success'] = 1;
} else {
    $_SESSION['password_error'] = $result['status'] === 400
        ? 'La contraseña actual no es correcta.'
        : ($result['error'] ?: 'No se pudo cambiar la contraseña.');
}

header('Location: mi_perfil.php');
exit();
