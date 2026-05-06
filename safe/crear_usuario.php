<?php
session_start();
header("Cache-Control: no-cache, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");
?>


<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear Usuario - Safe Residence</title>
    <link rel="stylesheet" href="css/estilos.css">
    <link rel="icon" href="http://10.0.0.6/logo.ico">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script><!--Libreria javaScript para crear alertar-->
</head>

<body>

    <!--codigo que recibe los datos y genera las alertas de errores y confimacion de creacion de usuario.-->
    <?php

     //iniciamos sesión para recibir los datos de las variables en crearUsuario.php

    // Verificar si la sesión está iniciada
    if (!isset($_SESSION['usuario'])) {
        // Redirigir al login si no hay sesión activa
        header("Location: index.php");
        exit();
    }

    

    //verificamos que el usuario ya existe en la base de datos
    if (isset($_SESSION["u_existente"]) && $_SESSION["u_existente"] == 1) {
        //script para mostrar la alerta utlizando la libreria SweetAlert 
        echo "<script>

        swal('Oops!', 'El usuario ya existe', 'error');
        </script>";

        unset($_SESSION["u_existente"]); //limpiamos la varible
    };

    //verificamos si las contraseñas son diferentes
    if (isset($_SESSION["password_diferente"]) && $_SESSION["password_diferente"] == 1) {
        //script para mostrar la alerta utlizando la libreria SweetAlert 
        echo "<script>

        swal('Oops!', 'Las contraseñas no coinciden', 'error');
        </script>";

        unset($_SESSION["password_diferente"]); //limpiamos la varible
    };

    //verificamos si los datos fueron insertados para mostrar la alerta
    if (isset($_SESSION["d_insertados"]) && $_SESSION["d_insertados"] == 1) {

        //script para mostrar la alerta utlizando la libreria SweetAlert 
        echo "<script>

        swal('¡Usuario creado Exitosamente!', 'Ya puedes hacer uso de tu usuario');
        </script>";

        unset($_SESSION["d_insertados"]); //limpiamos la variable
    };

    ?>

    
    <main>
        <!--formulario  Registro-->

        <div class="contenedor_register">
            <form action="crearUsuario.php" class="formulario-register" method="POST">
                <h2>Crear Usuario</h2>
                <input type="text" placeholder="Nombres" required name="nombres">
                <input type="text" placeholder="Apellidos" required name="apellidos">
                <input type="number" placeholder="Cédula" required name="cedula">
                <label class="datos_personales" for="perfil">Perfil:</label>

                <select id="perfil" name="rol" required>
                    <!--codigo php que trae los  roles de la base de datos y muestra su valor en un select-->
                    <?php
                    include("conecta.php");
                    $stmt = $conn->prepare("select id_rol, rol from roles");
                    $stmt->execute();
                    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                        echo "<option value='" . htmlspecialchars($row["id_rol"]) . "'>" . htmlspecialchars($row["rol"]) . "</option>";
                    }

                    ?>
                </select><br><br>

                <input type="number" placeholder="Apartamento" name="apartamento">
                <input type="number" placeholder="Telefono" required name="telefono">
                <input type="email" placeholder="Correo electronico" required name="email">
                <input type="text" placeholder="Usuario" required name="usuario">
                <!--Contraseña-->
                <input type="password" placeholder="Contraseña" required minlength="6" maxlength="10" name="password">
                <div>La contraseña debe tener minimo 6 maximo 10 caracteres</div>
                <input type="password" placeholder="Confirmar Contraseña" required name="c_password">

                <div class="checkbox-container">
                    <input type="checkbox" id="checkbox1" name="checkbox1" required>
                    <label class="datos_personales" for="checkbox1">Acepto que mis datos personales sean utilizados de acuerdo a la política de privacidad.</label>
                </div>




                <!--meu lateral-->
                <div class="sidebar">
                    <a href="panelAdministrador.php">Regresar</a>
                    <a href="panelAdministrador.php">
                        <i class="fa-solid fa-house"></i>
                        Inicio
                    </a>
                </div>
                <!--boton y crear-->
                <div class="botones">
                    <button type="submit" class="boton-pequeño">Crear</button>

                </div>
            </form>
        </div>
        <div class="contenedor_cerrar_sesion_consulta">
            <a href="cerrar_session.php" class="boton_cerrar_sesion">Cerrar Sesión</a>
        </div>
    </main>

</body>

</html>