<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header("Location: index.php");
    exit();
}

include 'helper.php';

header("Cache-Control: no-cache, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

$registros = [];
$url = 'http://api-python:8000/ingresos';
$json = @file_get_contents($url);
if ($json !== false) {
    $result = json_decode($json, true);
    if (is_array($result)) {
        $registros = $result;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Historial de Accesos - Safe Residence</title>
    <link rel="stylesheet" href="css/estilos.css">
    <link rel="icon" href="imagenes/logo.ico">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>
<body>

    <?php renderSidebar($_SESSION['id_rol'], 'historial'); ?>

    <main>
        <div class="page-header fade-in">
            <h1>
                <i class="fa-solid fa-clock-rotate-left"></i>
                Historial de Accesos
            </h1>
        </div>

        <div class="table-wrapper fade-in">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Residente</th>
                        <th>Fecha</th>
                        <th>Hora Ingreso</th>
                        <th>Hora Salida</th>
                        <th>Observaciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($registros)): ?>
                        <?php foreach ($registros as $registro): ?>
                            <tr>
                                <td><span class="cell-code"><?= htmlspecialchars($registro['id_ingreso']) ?></span></td>
                                <td><strong><?= htmlspecialchars($registro['residente']) ?></strong></td>
                                <td><?= htmlspecialchars($registro['fecha']) ?></td>
                                <td><span class="badge badge-success"><?= htmlspecialchars($registro['h_ingreso']) ?></span></td>
                                <td><span class="badge badge-accent"><?= htmlspecialchars($registro['h_salida']) ?></span></td>
                                <td><?= htmlspecialchars($registro['observaciones'] ?? '') ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="table-empty">
                                <i class="fa-solid fa-inbox"></i>
                                No se encontraron registros de accesos
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>

</body>
</html>
