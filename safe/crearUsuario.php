<?php

error_reporting(E_ERROR);

session_start();

include("conecta.php");

if (!isset($_SESSION['usuario']) || $_SESSION['id_rol'] != 1) {
    header('Location: index.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nombres = filter_input(INPUT_POST, 'nombres', FILTER_SANITIZE_SPECIAL_CHARS);
    $apellidos = filter_input(INPUT_POST, 'apellidos', FILTER_SANITIZE_SPECIAL_CHARS);
    $cedula = filter_input(INPUT_POST, 'cedula', FILTER_SANITIZE_NUMBER_INT);
    $rol = intval($_POST['rol']);
    $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
    $apartamento = filter_input(INPUT_POST, 'apartamento', FILTER_SANITIZE_NUMBER_INT);
    $telefono = filter_input(INPUT_POST, 'telefono', FILTER_SANITIZE_NUMBER_INT);
    $usuario = filter_input(INPUT_POST, 'usuario', FILTER_SANITIZE_SPECIAL_CHARS);
    $password = $_POST['password'];
    $c_password = $_POST['c_password'];

    if (!$email) {
        $_SESSION['email_invalido'] = 1;
        header('Location: crear_usuario.php');
        exit();
    }

    if ($password !== $c_password) {
        $_SESSION['password_diferente'] = 1;
        header('Location: crear_usuario.php');
        exit();
    }

    $data = json_encode([
        'nombres'  => $nombres,
        'apellidos'=> $apellidos,
        'cedula'   => $cedula,
        'telefono' => $telefono,
        'usuario'  => $usuario,
        'password' => $password,
        'email'    => $email,
        'id_rol'   => $rol,
    ]);

    $ch = curl_init('http://api-python:8000/users');
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
    curl_setopt($ch, CURLOPT_TIMEOUT, 10);

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $body = json_decode($response, true);
    curl_close($ch);

    if ($response === false) {
        $_SESSION['u_error_api'] = 1;
        header('Location: crear_usuario.php');
        exit();
    }

    if ($httpCode === 409 || ($body && isset($body['detail']) && str_contains($body['detail'], 'ya existe'))) {
        $_SESSION['u_existente'] = 1;
        header('Location: crear_usuario.php');
        exit();
    }

    if ($httpCode < 200 || $httpCode >= 300) {
        $_SESSION['u_error_api'] = 1;
        header('Location: crear_usuario.php');
        exit();
    }

    if ($rol === 4 && !empty($apartamento) && isset($body['id_usuario'])) {
        try {
            $id_usuario = intval($body['id_usuario']);

            $stmt = $conn->prepare('INSERT INTO propietarios(id_usuario) VALUES(:id_usuario)');
            $stmt->bindParam(':id_usuario', $id_usuario);
            $stmt->execute();

            $stmt2 = $conn->prepare('SELECT id_propietario FROM propietarios WHERE id_usuario = :id_usuario');
            $stmt2->bindParam(':id_usuario', $id_usuario);
            $stmt2->execute();
            $row = $stmt2->fetch(PDO::FETCH_ASSOC);
            $id_propietario = intval($row['id_propietario']);

            $stmt3 = $conn->prepare('INSERT INTO apartamentos(numero, id_propietario) VALUES(:numero, :id_propietario)');
            $stmt3->bindParam(':numero', $apartamento);
            $stmt3->bindParam(':id_propietario', $id_propietario);
            $stmt3->execute();
        } catch (PDOException $e) {
            error_log("Error creando propietario/apartamento: " . $e->getMessage());
        }
    }

    $_SESSION['d_insertados'] = 1;
    header('Location: crear_usuario.php');
    exit();
}
