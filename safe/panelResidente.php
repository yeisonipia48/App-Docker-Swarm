<?php
require_once __DIR__ . '/session.php';
start_secure_session();
include("helper.php");

if (!isset($_SESSION['usuario']) || !is_residente()) {
    header("Location: index.php");
    exit();
}

header("Cache-Control: no-cache, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

$pageTitle = 'Panel Residente';
include __DIR__ . '/partials/head.php';
?>
<body>

    <?php renderSidebar('dashboard'); ?>

    <main id="main-content">
        <div class="dashboard-header fade-in">
            <h1>
                <i class="fa-solid fa-house-user"></i>
                Panel de Residente
            </h1>
            <div class="user-badge">
                <div class="user-badge-avatar">
                    <?= e(strtoupper(substr((string) ($_SESSION['nombres'] ?? ''), 0, 1) . substr((string) ($_SESSION['apellidos'] ?? ''), 0, 1))) ?>
                </div>
                <div class="user-badge-info">
                    <div class="user-badge-name"><?= htmlspecialchars($_SESSION['nombres'] . ' ' . $_SESSION['apellidos']) ?></div>
                    <div class="user-badge-role"><?= e(role_is('propietario') ? 'Propietario' : 'Residente') ?></div>
                </div>
            </div>
        </div>

        <div class="alert alert-success fade-in" role="status">
            <i class="fa-solid fa-shield-halved"></i>
            <span>Esta información es privada: solo tú puedes ver tus datos y tus accesos.</span>
        </div>

        <div class="actions-grid">
            <a href="mis_accesos.php" class="action-card fade-in">
                <div class="action-card-icon primary">
                    <i class="fa-solid fa-clock-rotate-left"></i>
                </div>
                <h3>Mis Accesos</h3>
                <p>Consulta únicamente tus propios registros de ingreso y salida.</p>
            </a>

            <a href="mi_perfil.php" class="action-card fade-in">
                <div class="action-card-icon secondary">
                    <i class="fa-solid fa-id-card"></i>
                </div>
                <h3>Mi Perfil</h3>
                <p>Actualiza tus datos de contacto y correo electrónico.</p>
            </a>
        </div>
    </main>

</body>
</html>
