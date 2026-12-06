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

$nombres = trim((string) ($_POST['nombres'] ?? ''));
$apellidos = trim((string) ($_POST['apellidos'] ?? ''));
$telefono = preg_replace('/\D/', '', (string) ($_POST['telefono'] ?? ''));
$email = strtolower(trim((string) ($_POST['email'] ?? '')));

if ($nombres === '' || $apellidos === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $_SESSION['perfil_error'] = 'Revisa los datos: nombres, apellidos y un correo válido son obligatorios.';
    header('Location: mi_perfil.php');
    exit();
}

if ($telefono !== '' && !preg_match('/^\d{7,10}$/', $telefono)) {
    $_SESSION['perfil_error'] = 'El teléfono debe tener entre 7 y 10 dígitos.';
    header('Location: mi_perfil.php');
    exit();
}

// Solo se envían los campos que el usuario puede modificar: nunca id_rol ni cedula.
$result = api_patch('/users/' . current_user_id() . '/profile', [
    'nombres' => $nombres,
    'apellidos' => $apellidos,
    'telefono' => $telefono,
    'email' => $email,
]);

if ($result['ok']) {
    $_SESSION['nombres'] = $nombres;
    $_SESSION['apellidos'] = $apellidos;
    $_SESSION['email'] = $email;
    $_SESSION['perfil_success'] = 1;
} else {
    $_SESSION['perfil_error'] = $result['status'] === 409
        ? 'Ese correo ya está registrado por otro usuario.'
        : ($result['error'] ?: 'No se pudieron guardar los cambios.');
}

header('Location: mi_perfil.php');
exit();
