<?php

/**
 * Endpoint intermedio (BFF) para la vista de usuarios.
 *
 * El navegador no puede alcanzar http://api-python:8000 porque solo existe
 * dentro de la red overlay. Este endpoint corre en el contenedor PHP, usa el
 * cliente único y devuelve JSON listo para la interfaz.
 */

require_once __DIR__ . '/session.php';
start_secure_session();

require_once __DIR__ . '/helper.php';
require_once __DIR__ . '/api_client.php';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
send_security_headers();

if (!isset($_SESSION['usuario'])) {
    http_response_code(401);
    echo json_encode(['error' => 'No autenticado']);
    exit();
}

// Los residentes solo pueden consultar su propio registro.
if (!is_staff()) {
    $result = api_get('/users/' . current_user_id());

    if (!$result['ok']) {
        http_response_code(502);
        echo json_encode(['error' => $result['error']]);
        exit();
    }

    echo json_encode($result['data'] ? [$result['data']] : []);
    exit();
}

$result = api_get('/users');

if (!$result['ok']) {
    http_response_code(502);
    echo json_encode(['error' => $result['error']]);
    exit();
}

echo json_encode($result['data'] ?? []);
