<?php
session_start(); //iniciamos sesión para recibir los datos de las variables en crearUsuario.php
header("Cache-Control: no-cache, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrar Ingresos - Safe Residence</title>
    <link rel="stylesheet" href="css/estilos.css">
    <link rel="icon" href="http://10.0.0.6/logo.ico">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script><!--Libreria javaScript para crear alertar-->
</head>

<body>

    <!--codigo que recibe los datos y genera las alertas de errores y confimacion de creacion de usuario.-->
    <?php

    

    // Verificar si la sesión está iniciada
    if (!isset($_SESSION['usuario'])) {
        // Redirigir al login si no hay sesión activa
        header("Location: index.php");
        exit();
    }

    

    

    //verificamos si los datos fueron insertados para mostrar la alerta
    if (isset($_SESSION["d_insertados_ingreso"]) && $_SESSION["d_insertados_ingreso"] == 1) {

        //script para mostrar la alerta utlizando la libreria SweetAlert 
        echo "<script>

        swal('¡Registro creado Exitosamente!');
        </script>";

        unset($_SESSION["d_insertados_ingreso"]); //limpiamos la variable
    };

    ?>

    
    <main>
        <!--formulario  Registro-->

        <div class="contenedor_register">
            <form action="registrarIngresos.php" class="formulario-register" method="POST">
                <h2>REGISTRAR INGRESOS</h2>
                <h3>Fecha</h3>
                <input type="date"  required name="fecha">
                <h3>Hora Ingreso</h3>
                <input type="time" placeholder="" required name="h_ingreso">
                <h3>Hora Salida</h3>
                <input type="time" placeholder="" required name="h_salida">
                
                <h3>Usuario</h3>

                <select id="Usuario" name="id_usuario" required>
                    <!--codigo php que trae los usuarios de la base de datos y muestra su valor en un select-->
                    <?php
                    include("conecta.php");
                    $stmt = $conn->prepare("select id_usuario, concat(nombres, ' ',apellidos) as nombre from Usuarios");
                    $stmt->execute();
                    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                        echo "<option value='" . htmlspecialchars($row["id_usuario"]) . "'>" . htmlspecialchars($row["nombre"]) . "</option>";
                    }

                    ?>
                </select><br><br>

                <!--meu lateral-->
                <div class="sidebar">
                    <a href="panelVigilante.php">Regresar</a>
                    <a href="panelVigilante.php">
                        <i class="fa-solid fa-house"></i>
                        Inicio
                    </a>
                </div>
                <!--boton y crear-->
                <div class="botones">
                    <button type="submit" class="boton-pequeño">Ingresar</button>

                </div>
            </form>
        </div>
        <div class="contenedor_cerrar_sesion_consulta">
            <a href="cerrar_session.php" class="boton_cerrar_sesion">Cerrar Sesión</a>
        </div>
    </main>

</body>

</html>