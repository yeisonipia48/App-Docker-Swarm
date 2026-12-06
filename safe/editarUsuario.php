<?php
require_once __DIR__ . '/session.php';
start_secure_session();

require_once __DIR__ . '/helper.php';
require_once __DIR__ . '/api_client.php';

if (!isset($_SESSION['usuario']) || !is_admin()) {
    header('Location: index.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: consulta_usuarios.php');
    exit();
}

$id_usuario = (int) ($_POST['id_usuario'] ?? 0);
if ($id_usuario <= 0) {
    header('Location: consulta_usuarios.php');
    exit();
}

verify_csrf('editar_usuario.php?id=' . $id_usuario);

$nombres = trim((string) ($_POST['nombres'] ?? ''));
$apellidos = trim((string) ($_POST['apellidos'] ?? ''));
$cedula = preg_replace('/\D/', '', (string) ($_POST['cedula'] ?? ''));
$telefono = preg_replace('/\D/', '', (string) ($_POST['telefono'] ?? ''));
$email = strtolower(trim((string) ($_POST['email'] ?? '')));
$id_rol = filter_var($_POST['id_rol'] ?? null, FILTER_VALIDATE_INT);

$error = null;

if ($nombres === '' || $apellidos === '') {
    $error = 'Nombres y apellidos son obligatorios.';
} elseif (!preg_match('/^\d{6,15}$/', $cedula)) {
    $error = 'La cédula debe tener entre 6 y 15 dígitos.';
} elseif (!preg_match('/^\d{7,10}$/', $telefono)) {
    $error = 'El teléfono debe tener entre 7 y 10 dígitos.';
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $error = 'El correo electrónico no es válido.';
} elseif ($id_rol === false || $id_rol <= 0) {
    $error = 'Selecciona un rol válido.';
}

if ($error !== null) {
    $_SESSION['u_update_msg'] = $error;
    header('Location: editar_usuario.php?id=' . $id_usuario);
    exit();
}

$result = api_patch('/users/' . $id_usuario, [
    'nombres' => $nombres,
    'apellidos' => $apellidos,
    'cedula' => $cedula,
    'telefono' => $telefono,
    'email' => $email,
    'id_rol' => (int) $id_rol,
]);

if ($result['ok']) {
    $_SESSION['u_update_success'] = 1;

    if ($id_usuario === current_user_id()) {
        $_SESSION['nombres'] = $nombres;
        $_SESSION['apellidos'] = $apellidos;
        $_SESSION['email'] = $email;
        $_SESSION['id_rol'] = (int) $id_rol;
        if (isset($result['data']['rol'])) {
            $_SESSION['rol'] = (string) $result['data']['rol'];
        }
    }
} else {
    $_SESSION['u_update_msg'] = $result['status'] === 409
        ? 'La cédula o el correo ya están registrados por otro usuario.'
        : ($result['error'] ?: 'No se pudo actualizar el usuario.');
}

header('Location: editar_usuario.php?id=' . $id_usuario);
exit();
