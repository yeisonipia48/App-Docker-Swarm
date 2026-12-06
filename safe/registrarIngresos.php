<?php
require_once __DIR__ . '/session.php';
start_secure_session();

require_once __DIR__ . '/helper.php';
require_once __DIR__ . '/api_client.php';

header('Content-Type: application/json; charset=utf-8');
send_security_headers();

if (!isset($_SESSION['usuario']) || !is_staff()) {
    http_response_code(403);
    echo json_encode(['error' => 'No autorizado']);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Método no permitido']);
    exit();
}

verify_csrf('registrar_salidas_ingresos.php', true);

$input = file_get_contents('php://input');
$data = json_decode($input, true);

if (!is_array($data)) {
    http_response_code(400);
    echo json_encode(['error' => 'Datos JSON inválidos']);
    exit();
}

$fecha = (string) ($data['fecha'] ?? '');
$h_ingreso = (string) ($data['h_ingreso'] ?? '');
$h_salida = $data['h_salida'] ?? null;
$id_usuario = filter_var($data['id_usuario'] ?? null, FILTER_VALIDATE_INT);
$observaciones = trim((string) ($data['observaciones'] ?? ''));

if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $fecha)) {
    http_response_code(400);
    echo json_encode(['error' => 'La fecha no es válida']);
    exit();
}

if (!preg_match('/^\d{2}:\d{2}(:\d{2})?$/', $h_ingreso)) {
    http_response_code(400);
    echo json_encode(['error' => 'La hora de ingreso no es válida']);
    exit();
}

if ($h_salida !== null && $h_salida !== '' && !preg_match('/^\d{2}:\d{2}(:\d{2})?$/', (string) $h_salida)) {
    http_response_code(400);
    echo json_encode(['error' => 'La hora de salida no es válida']);
    exit();
}

if ($id_usuario === false || $id_usuario <= 0) {
    http_response_code(400);
    echo json_encode(['error' => 'Selecciona un usuario válido']);
    exit();
}

if (strlen($observaciones) > 500) {
    http_response_code(400);
    echo json_encode(['error' => 'Las observaciones no pueden superar 500 caracteres']);
    exit();
}

$payload = [
    'fecha' => $fecha,
    'h_ingreso' => $h_ingreso,
    'h_salida' => $h_salida !== '' ? $h_salida : null,
    'id_usuario' => (int) $id_usuario,
    'observaciones' => $observaciones !== '' ? $observaciones : null,
];

try {
    $result = api_post('/ingresos', $payload);

    if (!$result['ok']) {
        http_response_code($result['status'] >= 400 && $result['status'] < 600 ? $result['status'] : 502);
        echo json_encode(['error' => $result['error']]);
        exit();
    }

    http_response_code(201);
    echo json_encode($result['data']);
} catch (Throwable $e) {
    error_log('Error registrando acceso: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode(['error' => 'No se pudo registrar el acceso']);
}
