<?php
session_start();

if (!isset($_SESSION['usuario']) || $_SESSION['id_rol'] != 2) {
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
    <title>Panel Vigilante - Safe Residence</title>
    <link rel="stylesheet" href="css/estilos.css">
    <link rel="icon" href="imagenes/logo.ico">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>
<body>

    <?php renderSidebar($_SESSION['id_rol'], 'dashboard'); ?>

    <main>
        <div class="dashboard-header fade-in">
            <h1>
                <i class="fa-solid fa-user-shield"></i>
                Panel de Vigilancia
            </h1>
            <div class="user-badge">
                <div class="user-badge-avatar">
                    <?= strtoupper(substr($_SESSION['nombres'], 0, 1) . substr($_SESSION['apellidos'], 0, 1)) ?>
                </div>
                <div class="user-badge-info">
                    <div class="user-badge-name"><?= htmlspecialchars($_SESSION['nombres'] . ' ' . $_SESSION['apellidos']) ?></div>
                    <div class="user-badge-role">Vigilante</div>
                </div>
            </div>
        </div>

        <div class="actions-grid">
            <a href="registrar_salidas_ingresos.php" class="action-card fade-in">
                <div class="action-card-icon accent">
                    <i class="fa-solid fa-pen-to-square"></i>
                </div>
                <h3>Registrar Acceso</h3>
                <p>Registra el ingreso o salida de un residente o visitante.</p>
            </a>

            <a href="consultar_ingresos_salidas.php" class="action-card fade-in">
                <div class="action-card-icon primary">
                    <i class="fa-solid fa-clock-rotate-left"></i>
                </div>
                <h3>Historial de Accesos</h3>
                <p>Consulta los registros de ingresos y salidas del día.</p>
            </a>

            <a href="consulta_usuarios.php" class="action-card fade-in">
                <div class="action-card-icon secondary">
                    <i class="fa-solid fa-users"></i>
                </div>
                <h3>Consultar Usuarios</h3>
                <p>Visualiza la información de los residentes registrados.</p>
            </a>
        </div>
    </main>

</body>
</html>
