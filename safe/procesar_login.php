<?php
session_start();//iniciamos seccion para pasar variables a index.php
include('conecta.php');

// Sanear entradas
$usuario = filter_input(INPUT_POST, 'usuario',  FILTER_SANITIZE_SPECIAL_CHARS);
$password = $_POST['password'];
$password_error = 0; //variable que obtiene el valor 0 correcta 1 incorrecta
$user_error = 0;//variable que obtiene el valor 0 correcta 1 incorrecta

$_SESSION['usuario'] = $usuario;


try {
    // Consulta preparada con cláusula WHERE
    $stmt1 = $conn->prepare('SELECT id_usuario, usuario, password, id_rol FROM Usuarios WHERE usuario = :usuario');
    $stmt1->bindParam(':usuario', $usuario, PDO::PARAM_STR);
    $stmt1->execute();

    // Obtener el resultado
    $datos = $stmt1->fetch(PDO::FETCH_ASSOC);

    if ($datos) {
        // Verificar la contraseña
        if (password_verify($password, $datos['password'])) {

            switch ($datos["id_rol"]) {
                case 1:
                    header('Location: panelAdministrador.php');  //rendiđrigue al panel de administrador si el rol del usuario es 1
                    exit('');
                case 2:
                        header('Location: panelVigilante.php');  //rendirigue al panel de vigilante si el rol del usuario es 2
                case 3:
                        header('');
                case 4:
                        header('');
            }
        } else {
            
            $_SESSION['password_error'] = 1; //si la contraseña es incorrecta se cambia el valor a 1 y se envia a index.php para generar la alerta
            header('Location: index.php');  //rendirigue a indes.php
        }
    } else {
        
        $_SESSION['user_error'] = 1;//si el usuario es incorrecto se cambia el valor a 1 y se envia a index.php para generar la alerta
        header('Location: index.php'); //rendirigue a indes.php
    }
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}


