<?php
session_start();
include('conecta.php');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit();
}

$usuario = filter_input(INPUT_POST, 'usuario', FILTER_SANITIZE_SPECIAL_CHARS);
$password = $_POST['password'];

if (empty($usuario) || empty($password)) {
    header('Location: index.php');
    exit();
}

try {
    $stmt1 = $conn->prepare('SELECT id_usuario, usuario, password, id_rol, nombres, apellidos FROM Usuarios WHERE usuario = :usuario');
    $stmt1->bindParam(':usuario', $usuario, PDO::PARAM_STR);
    $stmt1->execute();

    $datos = $stmt1->fetch(PDO::FETCH_ASSOC);

    if ($datos && password_verify($password, $datos['password'])) {
        session_regenerate_id(true);

        $_SESSION['usuario'] = $datos['usuario'];
        $_SESSION['id_rol'] = $datos['id_rol'];
        $_SESSION['nombres'] = $datos['nombres'];
        $_SESSION['apellidos'] = $datos['apellidos'];

        switch ($datos["id_rol"]) {
            case 1:
                header('Location: panelAdministrador.php');
                exit();
            case 2:
                header('Location: panelVigilante.php');
                exit();
            case 3:
            case 4:
                header('Location: panelResidente.php');
                exit();
            default:
                header('Location: index.php');
                exit();
        }
    } else {
        if (!$datos) {
            $_SESSION['user_error'] = 1;
        } else {
            $_SESSION['password_error'] = 1;
        }
        header('Location: index.php');
        exit();
    }
} catch (PDOException $e) {
    error_log("Error login: " . $e->getMessage());
    header('Location: index.php');
    exit();
}


