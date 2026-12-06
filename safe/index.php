<?php
require_once __DIR__ . '/session.php';
start_secure_session();

require_once __DIR__ . '/helper.php';
send_security_headers();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Acceso al sistema de control residencial Safe Residence">
    <meta name="theme-color" content="#0F172A">
    <title>Iniciar Sesión - Safe Residence</title>
    <link rel="stylesheet" href="css/estilos.css">
    <link rel="icon" href="imagenes/logo.ico">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
    <script src="js/app.js" defer></script>
</head>
<body>

<?php
if (isset($_SESSION['csrf_error'])) {
    echo "<script>swal('Sesión expirada', 'La página expiró por seguridad. Intenta de nuevo.', 'warning');</script>";
    unset($_SESSION['csrf_error']);
}

if (isset($_SESSION['login_rate_error'])) {
    echo "<script>swal('Demasiados intentos', 'Espera un minuto antes de volver a intentar.', 'warning');</script>";
    unset($_SESSION['login_rate_error']);
}

if (isset($_SESSION['login_error'])) {
    echo "<script>swal('Error', 'Usuario o contraseña incorrectos', 'error');</script>";
    unset($_SESSION['login_error']);
}
?>

<div class="login-wrapper">
    <div class="login-card fade-in">
        <img src="imagenes/logo.png" alt="Safe Residence" class="login-logo">
        <h1 class="login-title">Safe Residence</h1>
        <p class="login-subtitle">Sistema de control de acceso residencial</p>

        <form action="procesar_login.php" method="POST">
            <?= csrf_field() ?>

            <div class="form-group">
                <label class="form-label" for="usuario">Usuario</label>
                <input type="text" id="usuario" name="usuario" placeholder="Ingresa tu usuario"
                       required autocomplete="username" autocapitalize="none" spellcheck="false"
                       maxlength="50" autofocus>
            </div>

            <div class="form-group">
                <label class="form-label" for="password">Contraseña</label>
                <div class="password-field">
                    <input type="password" id="password" name="password" placeholder="Ingresa tu contraseña"
                           required autocomplete="current-password" maxlength="72">
                    <button type="button" class="password-toggle" aria-label="Mostrar contraseña" aria-pressed="false">
                        <i class="fa-solid fa-eye" aria-hidden="true"></i>
                    </button>
                </div>
            </div>

            <button type="submit" class="btn btn-primary mt-lg">
                <i class="fa-solid fa-right-to-bracket" aria-hidden="true"></i>
                Iniciar sesión
            </button>
        </form>

        <p style="margin-top: var(--space-xl); font-size: 12px; color: var(--color-text-light);">
            <i class="fa-solid fa-building" aria-hidden="true" style="margin-right: 4px;"></i>
            Control de acceso residencial
        </p>
    </div>
</div>

</body>
</html>
