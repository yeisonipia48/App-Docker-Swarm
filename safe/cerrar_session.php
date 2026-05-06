<?php
session_start(); // Iniciar sesión

// Eliminar todas las variables de sesión
$_SESSION = [];

// Destruir la sesión en el servidor
session_destroy();

// Eliminar la cookie de sesión del navegador
if (isset($_COOKIE[session_name()])) {
    setcookie(session_name(), '', time() - 3600, '/');
}

// Redirigir al login o a la página de inicio
header("Location: index.php");
exit();
?>
