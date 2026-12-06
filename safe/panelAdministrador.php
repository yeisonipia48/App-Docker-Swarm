<?php
require_once __DIR__ . '/session.php';
start_secure_session();
include("helper.php");

if (!isset($_SESSION['usuario']) || !is_admin()) {
    header("Location: index.php");
    exit();
}

header("Cache-Control: no-cache, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

$pageTitle = 'Panel Administrador';
include __DIR__ . '/partials/head.php';
?>
<body>

    <?php renderSidebar('dashboard'); ?>

    <main id="main-content">
        <div class="dashboard-header fade-in">
            <h1>
                <i class="fa-solid fa-shield-halved"></i>
                Panel de Administración
            </h1>
            <div class="user-badge">
                <div class="user-badge-avatar">
                    <?= e(strtoupper(substr((string) ($_SESSION['nombres'] ?? ''), 0, 1) . substr((string) ($_SESSION['apellidos'] ?? ''), 0, 1))) ?>
                </div>
                <div class="user-badge-info">
                    <div class="user-badge-name"><?= htmlspecialchars($_SESSION['nombres'] . ' ' . $_SESSION['apellidos']) ?></div>
                    <div class="user-badge-role">Administrador</div>
                </div>
            </div>
        </div>

        <div class="actions-grid">
            <a href="consultar_ingresos_salidas.php" class="action-card fade-in">
                <div class="action-card-icon primary">
                    <i class="fa-solid fa-right-to-bracket"></i>
                </div>
                <h3>Registro de Accesos</h3>
                <p>Consulta el historial completo de ingresos y salidas del edificio.</p>
            </a>

            <a href="consulta_usuarios.php" class="action-card fade-in">
                <div class="action-card-icon secondary">
                    <i class="fa-solid fa-users-gear"></i>
                </div>
                <h3>Gestión de Usuarios</h3>
                <p>Administra los perfiles de residentes, propietarios y vigilantes.</p>
            </a>

            <a href="crear_usuario.php" class="action-card fade-in">
                <div class="action-card-icon accent">
                    <i class="fa-solid fa-user-plus"></i>
                </div>
                <h3>Crear Usuario</h3>
                <p>Registra un nuevo usuario en el sistema de Safe Residence.</p>
            </a>
        </div>
    </main>

</body>
</html>
