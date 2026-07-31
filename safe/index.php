<?php
session_start();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión - Safe Residence</title>
    <link rel="stylesheet" href="css/estilos.css">
    <link rel="icon" href="imagenes/logo.ico">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
</head>
<body>

<?php
if (isset($_SESSION["password_error"]) && $_SESSION["password_error"] == 1) {
    echo "<script>swal('Error', 'Contraseña incorrecta', 'error');</script>";
    unset($_SESSION["password_error"]);
}

if (isset($_SESSION["user_error"]) && $_SESSION["user_error"] == 1) {
    echo "<script>swal('Error', 'Usuario incorrecto', 'error');</script>";
    unset($_SESSION["user_error"]);
}
?>

<div class="login-wrapper">
    <div class="login-card fade-in">
        <img src="imagenes/logo.png" alt="Safe Residence" class="login-logo">
        <h1 class="login-title">Safe Residence</h1>
        <p class="login-subtitle">Sistema de control de acceso residencial</p>
        
        <form action="procesar_login.php" method="POST">
            <div class="form-group">
                <label class="form-label" for="usuario">Usuario</label>
                <input type="text" id="usuario" name="usuario" placeholder="Ingresa tu usuario" required autocomplete="username">
            </div>
            
            <div class="form-group">
                <label class="form-label" for="password">Contraseña</label>
                <input type="password" id="password" name="password" placeholder="Ingresa tu contraseña" required autocomplete="current-password">
            </div>
            
            <button type="submit" class="btn btn-primary mt-lg">
                <i class="fa-solid fa-right-to-bracket"></i>
                Iniciar sesión
            </button>
        </form>
        
        <p style="margin-top: var(--space-xl); font-size: 12px; color: var(--color-text-light);">
            <i class="fa-solid fa-building" style="margin-right: 4px;"></i>
            Control de acceso residencial
        </p>
    </div>
</div>

</body>
</html>
