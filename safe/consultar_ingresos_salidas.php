<?php
session_start(); // Iniciar sesión
header("Cache-Control: no-cache, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");
include 'conecta.php';

try {
    // Consulta para obtener ingresos y salidas con el nombre del usuario
    $query = "SELECT ingresos.id_ingreso, Usuarios.nombres, Usuarios.apellidos, ingresos.fecha, ingresos.h_ingreso, ingresos.h_salida, ifnull(ingresos.observaciones, '') as observaciones
              FROM ingresos 
              INNER JOIN Usuarios ON ingresos.id_usuario = Usuarios.id_usuario";
    $stmt = $conn->prepare($query);
    $stmt->execute();
    $registros = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>

<?php


// Verificar si la sesión está iniciada
if (!isset($_SESSION['usuario'])) {
    // Redirigir al login si no hay sesión activa
    header("Location: index.php");
    exit();
}


?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Consulta de Ingresos y Salidas</title>
    <link rel="stylesheet" href="css/estilos.css">
    <link rel="icon" href="http://10.0.0.6/logo.ico">
</head>
<body>
    
    <main class="contenedor_pantalla_admin">
        <div class="contenedor_consulta_usuarios">
            <table class="tabla_ingresos">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Fecha</th>
                        <th>Hora de Ingreso</th>
                        <th>Hora de Salida</th>
                        <th>Observaciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($registros)): ?>
                        <?php foreach ($registros as $registro): ?>
                            <tr>
                                <td><?= htmlspecialchars($registro['id_ingreso']) ?></td>
                                <td><?= htmlspecialchars($registro['nombres'] . ' ' . $registro['apellidos']) ?></td>
                                <td><?= htmlspecialchars($registro['fecha']) ?></td>
                                <td><?= htmlspecialchars($registro['h_ingreso']) ?></td>
                                <td><?= htmlspecialchars($registro['h_salida']) ?></td>
                                <td><?= htmlspecialchars($registro['observaciones']) ?? ''?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr></tr>
                            <td colspan="6">No se encontraron registros.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        
        
    </main>
    <!--meu lateral-->
    <?php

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
</body>
</html>