<?php

/**
 * Cabecera HTML reutilizable.
 *
 * Antes cada página repetía el <!DOCTYPE>, <head>, hojas de estilo y CDNs.
 * Uso:
 *   $pageTitle = 'Usuarios';
 *   $withSweetAlert = true; // opcional
 *   include __DIR__ . '/partials/head.php';
 */

$pageTitle = $pageTitle ?? 'Safe Residence';
$withSweetAlert = $withSweetAlert ?? false;

send_security_headers();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Safe Residence - control de acceso residencial">
    <meta name="theme-color" content="#0F172A">
    <?= csrf_meta() ?>
    <title><?= e($pageTitle) ?> - Safe Residence</title>
    <link rel="stylesheet" href="css/estilos.css">
    <link rel="icon" href="imagenes/logo.ico">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <?php if ($withSweetAlert): ?>
    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
    <?php endif; ?>
    <script src="js/app.js" defer></script>
</head>
