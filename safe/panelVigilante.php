<?php
require_once __DIR__ . '/session.php';
start_secure_session();
include("helper.php");

if (!isset($_SESSION['usuario']) || !is_vigilante()) {
    header("Location: index.php");
    exit();
}

header("Cache-Control: no-cache, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

$pageTitle = 'Panel Vigilante';
include __DIR__ . '/partials/head.php';
?>
<body>

    <?php renderSidebar('dashboard'); ?>

    <main id="main-content">
        <div class="dashboard-header fade-in">
            <h1>
                <i class="fa-solid fa-user-shield"></i>
                Panel de Vigilancia
            </h1>
            <div class="user-badge">
                <div class="user-badge-avatar">
                    <?= e(strtoupper(substr((string) ($_SESSION['nombres'] ?? ''), 0, 1) . substr((string) ($_SESSION['apellidos'] ?? ''), 0, 1))) ?>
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
