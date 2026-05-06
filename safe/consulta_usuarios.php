<?php
session_start(); // Iniciar sesión
error_reporting(E_ERROR);

// Verificar si la sesión está iniciada
if (!isset($_SESSION['usuario'])) {
    // Redirigir al login si no hay sesión activa
    header("Location: index.php");
    exit();
}

header("Cache-Control: no-cache, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Consulta de Usuarios - Safe Residence</title>
    <link rel="stylesheet" href="css/estilos.css">
    <link rel="icon" href="http://10.0.0.6/logo.ico">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>

<body>
    
    <main>
        <div class="contenedor_consulta_usurios">
            <h1>Consulta de Usuarios</h1>
            <!--tabla con la informacion de consulta de usuarios-->
            <table action="consultaUsuarios.php" method="POST">
                <tr>
                    <th>id_usuario</th>
                    <th>Nombres</th>
                    <th>Apellidos</th>
                    <th>Cedula</th>
                    <th>Telefono</th>
                    <th>E-mail</th>
                    <th>Usuario</th>
                    <th>Rol</th>
                    <th>Editar</th>

                </tr>
                <!--Datos de los usuarios-->
                <?php
                //Consultar tabla usuarios
               //include("consultaUsuarios.php");
              	//$stmt = $conn->prepare("$query");
                //$stmt->execute();
                //while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
		$url = 'http://api-python:8000/users';
                $json = file_get_contents($url);
                $result = json_decode($json, true);
                foreach ($result as $row) {
                    echo "<tr>";
                    echo "<td>" . htmlspecialchars($row["id_usuario"]) . "</td>";
                    
                    echo "<td>" . htmlspecialchars($row["nombres"]) . "</td>";
                    echo "<td>" . htmlspecialchars($row["apellidos"]) . "</td>";
                    echo "<td>" . htmlspecialchars($row["cedula"]) . "</td>";
                    
                    echo "<td>" . htmlspecialchars($row["telefono"]) . "</td>";
                    echo "<td>" . htmlspecialchars($row["email"]) . "</td>";
                    echo "<td>" . htmlspecialchars($row["usuario"]) . "</td>";
                    echo "<td>" . htmlspecialchars($row["rol"]) . "</td>";
                    echo "<td>
                        <div class='checkbox-container'>
                            <button>
                                <i class='fa-solid fa-user-pen'></i>
                            </button>
                        </div>
                    </td>";
                    echo "</tr>";
                }

                ?>
            </table>


        </div>
        <!--boton de cerrar sesion -->
        <div class="contenedor_cerrar_sesion_consulta">
            <a href="cerrar_session.php" class="boton_cerrar_sesion">Cerrar Sesión</a>
            
            <?php
		include("conecta.php");
            // Acceder a la información del usuario
                $usuario = $_SESSION['usuario'];
                $rol_login = $conn->prepare("select r.rol from Usuarios u inner join roles r on u.id_rol = r.id_rol where u.usuario = :usuario");
                $rol_login->bindParam(':usuario', $usuario, PDO::PARAM_STR);
                $rol_login->execute();
                $rol = $rol_login->fetch(PDO::FETCH_ASSOC);
                $rol = $rol['rol'];
                
                switch($rol){
                    case 'Administrador':
                        echo '
                            <div class="sidebar">
                                    <a href="panelAdministrador.php">Regresar</a>
                                    <a href="panelAdministrador.php">
                                        <i class="fa-solid fa-house"></i>
                                        Inicio
                                    </a>
                            </div>';
                    case 'Vigilante':
                        echo '
                            <div class="sidebar">
                                    <a href="panelVigilante.php">Regresar</a>
                                    <a href="panelVigilante.php">
                                        <i class="fa-solid fa-house"></i>
                                        Inicio
                                    </a>
                            </div>';
                }

            
           
            
            ?>

            

    </main>



</body>

</html>
