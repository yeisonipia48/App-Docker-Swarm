<?php

/**
 * Autorización basada en el nombre del rol.
 *
 * Los IDs de la tabla `roles` no son estables (por ejemplo, en producción el
 * rol Residente quedó con id_rol = 141). Por eso nunca se comparan números:
 * el login guarda el nombre del rol en sesión y aquí se normaliza.
 */

function current_role(): string
{
    return strtolower(trim((string) ($_SESSION['rol'] ?? '')));
}

function role_is(string ...$roles): bool
{
    $normalized = array_map(static fn (string $role): string => strtolower(trim($role)), $roles);

    return in_array(current_role(), $normalized, true);
}

function is_admin(): bool
{
    return role_is('administrador');
}

function is_vigilante(): bool
{
    return role_is('vigilante');
}

function is_residente(): bool
{
    return role_is('residente', 'propietario');
}

function is_staff(): bool
{
    return is_admin() || is_vigilante();
}

function current_user_id(): int
{
    return (int) ($_SESSION['id_usuario'] ?? 0);
}

function panel_home(): string
{
    if (is_admin()) {
        return 'panelAdministrador.php';
    }
    if (is_vigilante()) {
        return 'panelVigilante.php';
    }
    if (is_residente()) {
        return 'panelResidente.php';
    }

    return 'index.php';
}

function redirigirSegunRol()
{
    if (!isset($_SESSION['usuario'])) {
        header('Location: index.php');
        exit();
    }

    $panel = panel_home();
    if ($panel === 'index.php') {
        header('Location: index.php');
        exit();
    }

    return $panel;
}

function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function send_security_headers(): void
{
    if (headers_sent()) {
        return;
    }

    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: DENY');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header('Permissions-Policy: geolocation=(), microphone=(), camera=()');
    header(
        "Content-Security-Policy: default-src 'self'; "
        . "script-src 'self' 'unsafe-inline' https://cdnjs.cloudflare.com https://unpkg.com; "
        . "style-src 'self' 'unsafe-inline' https://cdnjs.cloudflare.com; "
        . "img-src 'self' data:; "
        . "font-src 'self' https://cdnjs.cloudflare.com data:; "
        . "connect-src 'self'; "
        . "frame-ancestors 'none'; "
        . "base-uri 'self'; "
        . "form-action 'self'"
    );
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token']) || !is_string($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

function csrf_meta(): string
{
    return '<meta name="csrf-token" content="' . e(csrf_token()) . '">';
}

function verify_csrf(string $fallback = 'index.php', bool $json = false): void
{
    $token = $_POST['csrf_token'] ?? ($_SERVER['HTTP_X_CSRF_TOKEN'] ?? '');

    if (is_string($token) && $token !== '' && hash_equals(csrf_token(), $token)) {
        return;
    }

    if ($json) {
        http_response_code(419);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['error' => 'Token de seguridad inválido o expirado']);
        exit();
    }

    $_SESSION['csrf_error'] = 1;
    header('Location: ' . $fallback);
    exit();
}

function renderSidebar($activePage = '')
{
    $navItems = [
        ['url' => panel_home(), 'icon' => 'fa-gauge-high', 'label' => 'Dashboard', 'id' => 'dashboard'],
    ];

    if (is_staff()) {
        $navItems[] = ['url' => 'consulta_usuarios.php', 'icon' => 'fa-users', 'label' => 'Usuarios', 'id' => 'usuarios'];
        $navItems[] = ['url' => 'consultar_ingresos_salidas.php', 'icon' => 'fa-clock-rotate-left', 'label' => 'Historial', 'id' => 'historial'];
        $navItems[] = ['url' => 'mi_perfil.php', 'icon' => 'fa-id-card', 'label' => 'Mi Perfil', 'id' => 'perfil'];
    } else {
        $navItems[] = ['url' => 'mi_perfil.php', 'icon' => 'fa-id-card', 'label' => 'Mi Perfil', 'id' => 'perfil'];
        $navItems[] = ['url' => 'mis_accesos.php', 'icon' => 'fa-clock-rotate-left', 'label' => 'Mis Accesos', 'id' => 'accesos'];
    }

    if (is_admin()) {
        $navItems[] = ['url' => 'crear_usuario.php', 'icon' => 'fa-user-plus', 'label' => 'Nuevo Usuario', 'id' => 'nuevo'];
    } elseif (is_vigilante()) {
        $navItems[] = ['url' => 'registrar_salidas_ingresos.php', 'icon' => 'fa-pen-to-square', 'label' => 'Registrar', 'id' => 'registrar'];
    }
    ?>
    <a class="skip-link" href="#main-content">Saltar al contenido</a>
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-brand">
            <img src="imagenes/logo.png" alt="Safe" class="sidebar-logo">
        </div>
        <nav class="sidebar-nav" aria-label="Navegación principal">
            <?php foreach ($navItems as $item): ?>
            <a href="<?= e($item['url']) ?>"
               class="<?= ($activePage === $item['id']) ? 'active' : '' ?>"
               aria-label="<?= e($item['label']) ?>"
               <?= ($activePage === $item['id']) ? 'aria-current="page"' : '' ?>>
                <i class="fa-solid <?= e($item['icon']) ?>" aria-hidden="true"></i>
                <span class="nav-label"><?= e($item['label']) ?></span>
            </a>
            <?php endforeach; ?>
        </nav>
        <div class="sidebar-footer">
            <form action="cerrar_session.php" method="POST" class="logout-form">
                <?= csrf_field() ?>
                <button type="submit" class="logout" aria-label="Cerrar sesión">
                    <i class="fa-solid fa-right-from-bracket" aria-hidden="true"></i>
                    <span class="nav-label">Salir</span>
                </button>
            </form>
        </div>
    </aside>
    <?php
}
