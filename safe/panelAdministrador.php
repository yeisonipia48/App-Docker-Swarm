<?php
session_start(); // Iniciar sesión
error_reporting(E_ERROR);



// Verificar si la sesión está iniciada
if (!isset($_SESSION['usuario'])) {
    // Redirigir al login si no hay sesión activa
    header("Location: index.php");
    exit();
}

header("Cache-Control: no-cache, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

?>


<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Safe Residence</title>
    <link rel="stylesheet" href="css/estilos.css">
    <link rel="icon" href="http://10.0.2.7:8083/logo.ico">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link href="https://cdn.jsdelivr.net/npm/@n8n/chat/dist/style.css" rel="stylesheet" />
</head>

<body>


    <main>
        <div class="contenedor_logo">
            <header>
                <img src="http://10.0.2.7:8083/logo.png" alt="logo">
                <h1>Bienvenido a nuestro sistema</h1>
            </header>
        </div>
        <!--botones de consultar ingresos, usuarios y crear perfil -->
        <div class="contenedor_pantalla_admin">
            <div class="botones_inicio">
                <a href="consultar_ingresos_salidas.php" class="boton_admon">Consulta Ingresos y Salidas del Edificio</a>
                <a href="consulta_usuarios.php" class="boton_admon">Consulta de Usuarios de Safe Residence</a>
                <a href="crear_usuario.php" class="boton_admon">Crear Nuevo Perfil de Usuario</a>
            </div>
           


        </div>
        
        <div class="boton_cerrar_sesion">
            <a href="cerrar_session.php" >Cerrar Sesión</a>
        </div>
    </main>

    
    <script type="module">
        import { createChat } from 'https://cdn.jsdelivr.net/npm/@n8n/chat/dist/chat.bundle.es.js';

        createChat({
            webhookUrl: 'http://localhost:5678/webhook/9699cd3a-5ac7-4b1b-b260-a281b460bf94/chat',
            title: 'Safe Residence',
            welcomeMessage: 'Hola, ¿En que puedo ayudar hoy?'
        });
    </script>

</body>


</html>
