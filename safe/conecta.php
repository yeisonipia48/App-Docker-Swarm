<?php

// Función auxiliar para leer desde la RAM de forma segura
function get_secret($secret_name) {
    $path = "/run/secrets/" . $secret_name;
    if (file_exists($path)) {
        return trim(file_get_contents($path));
    }
    return getenv($secret_name); // Fallback por si acaso
}

$user = get_secret('db_user');
$password = get_secret('db_password');
$servidor = get_secret('db_host');
$database = get_secret('db'); // O el nombre que le hayas dado al secreto

try {
    $dsn = "mysql:host=$servidor;dbname=$database;charset=utf8";
    $conn = new PDO($dsn, $user, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Si la base de datos ya viene en el DSN, no necesitas el "use"
    // Pero si lo usas, asegúrate de que la variable $database sea la correcta
} catch (PDOException $e) {
    echo 'Error de conexión: ' . $e->getMessage();
    exit; // Detenemos la ejecución si no hay conexión
}
