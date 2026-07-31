<?php

function redirigirSegunRol() {
    if (!isset($_SESSION['usuario'])) {
        header('Location: index.php');
        exit();
    }

    $rol = $_SESSION['id_rol'] ?? null;

    switch ($rol) {
        case 1:
            return 'panelAdministrador.php';
        case 2:
            return 'panelVigilante.php';
        case 3:
        case 4:
            return 'panelResidente.php';
        default:
            header('Location: index.php');
            exit();
    }
}

function renderSidebar($rol, $activePage = '') {
    switch ($rol) {
        case 1:
            $panel = 'panelAdministrador.php';
            break;
        case 2:
            $panel = 'panelVigilante.php';
            break;
        case 3:
        case 4:
            $panel = 'panelResidente.php';
            break;
        default:
            $panel = 'index.php';
            break;
    }

    $navItems = [
        ['url' => $panel, 'icon' => 'fa-gauge-high', 'label' => 'Dashboard', 'id' => 'dashboard'],
        ['url' => 'consulta_usuarios.php', 'icon' => 'fa-users', 'label' => 'Usuarios', 'id' => 'usuarios'],
        ['url' => 'consultar_ingresos_salidas.php', 'icon' => 'fa-clock-rotate-left', 'label' => 'Historial', 'id' => 'historial'],
    ];

    if ($rol == 1) {
        $navItems[] = ['url' => 'crear_usuario.php', 'icon' => 'fa-user-plus', 'label' => 'Nuevo Usuario', 'id' => 'nuevo'];
    } else {
        $navItems[] = ['url' => 'registrar_salidas_ingresos.php', 'icon' => 'fa-pen-to-square', 'label' => 'Registrar', 'id' => 'registrar'];
    }
    ?>
    <aside class="sidebar">
        <div class="sidebar-brand">
            <img src="imagenes/logo.png" alt="Safe" class="sidebar-logo">
        </div>
        <nav class="sidebar-nav">
            <?php foreach ($navItems as $item): ?>
            <a href="<?= $item['url'] ?>" class="<?= ($activePage === $item['id']) ? 'active' : '' ?>">
                <i class="fa-solid <?= $item['icon'] ?>"></i>
                <span class="nav-label"><?= $item['label'] ?></span>
            </a>
            <?php endforeach; ?>
        </nav>
        <div class="sidebar-footer">
            <a href="cerrar_session.php" class="logout">
                <i class="fa-solid fa-right-from-bracket"></i>
                <span class="nav-label">Salir</span>
            </a>
        </div>
    </aside>
    <?php
}
