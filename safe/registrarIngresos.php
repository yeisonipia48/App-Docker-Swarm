<?php

error_reporting(E_ERROR);

session_start(); // Iniciamos sesión para enviar datos a registrar_salidas_ingresos.php

// Incluimos el archivo que conecta a la base de datos
include("conecta.php");

if ($_SERVER['REQUEST_METHOD'] == 'POST'){
    $fecha = $_POST['fecha'];
    $h_ingreso = $_POST['h_ingreso'];
    $h_salida = $_POST['h_salida'];
    $id_usuario = intval($_POST['id_usuario']);

    

    $d_insertados_ingreso = 0; // 0: datos no insertados, 1: datos insertados

    try {

        $stmtingreso = $conn->prepare('INSERT INTO ingresos(fecha, h_ingreso, h_salida, id_usuario) VALUES (:fecha, :h_ingreso, :h_salida, :id_usuario)');
        $stmtingreso->bindParam(':fecha', $fecha);
        $stmtingreso->bindParam(':h_ingreso', $h_ingreso);
        $stmtingreso->bindParam(':h_salida', $h_salida);
        $stmtingreso->bindParam(':id_usuario', $id_usuario);

        $stmtingreso->execute();

        $d_insertados_ingreso = 1; // datos insertados
        $_SESSION['d_insertados_ingreso'] = 1;
        header('Location: registrar_salidas_ingresos.php');
        
        exit();
    } catch (PDOException $e) {
        echo 'Error al insertar datos: ' . $e->getMessage();
        exit();
    }
}

    