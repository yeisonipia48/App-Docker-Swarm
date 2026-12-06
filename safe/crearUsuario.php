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
    header('Location: crear_usuario.php');
    exit();
}

verify_csrf('crear_usuario.php');

$nombres = trim((string) ($_POST['nombres'] ?? ''));
$apellidos = trim((string) ($_POST['apellidos'] ?? ''));
$cedula = preg_replace('/\D/', '', (string) ($_POST['cedula'] ?? ''));
$telefono = preg_replace('/\D/', '', (string) ($_POST['telefono'] ?? ''));
$email = strtolower(trim((string) ($_POST['email'] ?? '')));
$usuario = trim((string) ($_POST['usuario'] ?? ''));
$password = (string) ($_POST['password'] ?? '');
$c_password = (string) ($_POST['c_password'] ?? '');
$apartamento = trim((string) ($_POST['apartamento'] ?? ''));
$rol = filter_var($_POST['rol'] ?? null, FILTER_VALIDATE_INT);

$error = null;

if ($nombres === '' || $apellidos === '') {
    $error = 'Nombres y apellidos son obligatorios.';
} elseif (!preg_match('/^\d{6,15}$/', $cedula)) {
    $error = 'La cédula debe tener entre 6 y 15 dígitos.';
} elseif (!preg_match('/^\d{7,10}$/', $telefono)) {
    $error = 'El teléfono debe tener entre 7 y 10 dígitos.';
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $error = 'El correo electrónico no es válido.';
} elseif (!preg_match('/^[A-Za-z0-9_.-]{3,50}$/', $usuario)) {
    $error = 'El usuario solo admite letras, números, punto, guion y guion bajo (3 a 50 caracteres).';
} elseif (strlen($password) < 8 || strlen($password) > 72) {
    $error = 'La contraseña debe tener entre 8 y 72 caracteres.';
} elseif ($password !== $c_password) {
    $error = 'Las contraseñas no coinciden.';
} elseif ($rol === false || $rol <= 0) {
    $error = 'Selecciona un rol válido.';
} elseif ($apartamento !== '' && !preg_match('/^\d{1,4}$/', $apartamento)) {
    $error = 'El apartamento debe tener entre 1 y 4 dígitos.';
}

if ($error !== null) {
    $_SESSION['u_error_msg'] = $error;
    header('Location: crear_usuario.php');
    exit();
}

$payload = [
    'nombres' => $nombres,
    'apellidos' => $apellidos,
    'cedula' => $cedula,
    'telefono' => $telefono,
    'usuario' => $usuario,
    'password' => $password,
    'email' => $email,
    'id_rol' => (int) $rol,
];

if ($apartamento !== '') {
    $payload['apartamento'] = $apartamento;
}

$result = api_post('/users', $payload);

if (!$result['ok']) {
    if ($result['status'] === 409) {
        $_SESSION['u_existente'] = 1;
    } elseif ($result['status'] === 422) {
        $_SESSION['u_error_msg'] = 'Revisa los datos: hay campos inválidos o fuera de rango.';
    } else {
        $_SESSION['u_error_msg'] = $result['error'] ?: 'No se pudo crear el usuario.';
    }
    header('Location: crear_usuario.php');
    exit();
}

$_SESSION['d_insertados'] = 1;
header('Location: crear_usuario.php');
exit();
