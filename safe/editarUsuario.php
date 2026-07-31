<?php

error_reporting(E_ERROR);

session_start();

if (!isset($_SESSION['usuario']) || $_SESSION['id_rol'] != 1) {
    header('Location: index.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $id_usuario = intval($_POST['id_usuario'] ?? 0);
    $nombres = filter_input(INPUT_POST, 'nombres', FILTER_SANITIZE_SPECIAL_CHARS);
    $apellidos = filter_input(INPUT_POST, 'apellidos', FILTER_SANITIZE_SPECIAL_CHARS);
    $cedula = filter_input(INPUT_POST, 'cedula', FILTER_SANITIZE_NUMBER_INT);
    $telefono = filter_input(INPUT_POST, 'telefono', FILTER_SANITIZE_NUMBER_INT);
    $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
    $id_rol = intval($_POST['id_rol'] ?? 0);

    if ($id_usuario <= 0 || !$email) {
        $_SESSION['u_update_error'] = 1;
        header('Location: editar_usuario.php?id=' . $id_usuario);
        exit();
    }

    $data = json_encode([
        'nombres'  => $nombres,
        'apellidos'=> $apellidos,
        'cedula'   => $cedula,
        'telefono' => $telefono,
        'email'    => $email,
        'id_rol'   => $id_rol,
    ]);

    $ch = curl_init('http://api-python:8000/users/' . $id_usuario);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'PATCH');
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
    curl_setopt($ch, CURLOPT_TIMEOUT, 10);

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($response !== false && $httpCode >= 200 && $httpCode < 300) {
        $_SESSION['u_update_success'] = 1;
    } else {
        $_SESSION['u_update_error'] = 1;
    }

    header('Location: editar_usuario.php?id=' . $id_usuario);
    exit();
}
