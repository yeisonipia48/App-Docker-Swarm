<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header("Location: index.php");
    exit();
}

include("helper.php");

header("Cache-Control: no-cache, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Usuarios - Safe Residence</title>
    <link rel="stylesheet" href="css/estilos.css">
    <link rel="icon" href="imagenes/logo.ico">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>
<body>

    <?php renderSidebar($_SESSION['id_rol'], 'usuarios'); ?>

    <main>
        <div class="page-header fade-in">
            <h1>
                <i class="fa-solid fa-users"></i>
                Gestión de Usuarios
            </h1>
        </div>

        <div class="table-wrapper fade-in">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombres</th>
                        <th>Apellidos</th>
                        <th>Cédula</th>
                        <th>Teléfono</th>
                        <th>Email</th>
                        <th>Usuario</th>
                        <th>Rol</th>
                        <?php if ($_SESSION['id_rol'] == 1): ?>
                        <th>Acciones</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $url = 'http://api-python:8000/users';
                    $json = @file_get_contents($url);
                    if ($json !== false) {
                        $result = json_decode($json, true);
                        if (is_array($result)) {
                            foreach ($result as $row) {
                                echo "<tr>";
                                echo "<td><span class='cell-code'>" . htmlspecialchars($row["id_usuario"] ?? '') . "</span></td>";
                                echo "<td>" . htmlspecialchars($row["nombres"] ?? '') . "</td>";
                                echo "<td>" . htmlspecialchars($row["apellidos"] ?? '') . "</td>";
                                echo "<td><span class='cell-code'>" . htmlspecialchars($row["cedula"] ?? '') . "</span></td>";
                                echo "<td>" . htmlspecialchars($row["telefono"] ?? '') . "</td>";
                                echo "<td>" . htmlspecialchars($row["email"] ?? '') . "</td>";
                                echo "<td>" . htmlspecialchars($row["usuario"] ?? '') . "</td>";
                                echo "<td><span class='badge badge-primary'>" . htmlspecialchars($row["rol"] ?? '') . "</span></td>";
                                if ($_SESSION['id_rol'] == 1) {
                                    echo "<td><a href='editar_usuario.php?id=" . htmlspecialchars($row["id_usuario"] ?? '') . "' class='btn btn-outline btn-icon' title='Editar'><i class='fa-solid fa-pen'></i></a></td>";
                                }
                                echo "</tr>";
                            }
                        }
                    } else {
                        echo "<tr><td colspan='" . ($_SESSION['id_rol'] == 1 ? 9 : 8) . "' class='table-empty'><i class='fa-solid fa-users-slash'></i>Error al conectar con el servicio de usuarios</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </main>

</body>
</html>
