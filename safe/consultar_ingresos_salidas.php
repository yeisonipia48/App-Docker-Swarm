<?php
require_once __DIR__ . '/session.php';
start_secure_session();

require_once __DIR__ . '/helper.php';
require_once __DIR__ . '/api_client.php';

if (!isset($_SESSION['usuario'])) {
    header('Location: index.php');
    exit();
}

if (!is_staff()) {
    header('Location: mis_accesos.php');
    exit();
}

header('Cache-Control: no-cache, no-store, must-revalidate');
header('Pragma: no-cache');
header('Expires: 0');

$registrosResult = api_get('/ingresos');
$registros = $registrosResult['ok'] ? ($registrosResult['data'] ?? []) : [];
$apiError = $registrosResult['ok'] ? null : $registrosResult['error'];

$pageTitle = 'Historial de Accesos';
include __DIR__ . '/partials/head.php';
?>
<body>

    <?php renderSidebar('historial'); ?>

    <main id="main-content">
        <div class="page-header fade-in">
            <h1>
                <i class="fa-solid fa-clock-rotate-left" aria-hidden="true"></i>
                Historial de Accesos
            </h1>
        </div>

        <?php if ($apiError): ?>
        <div class="alert alert-error" role="alert">
            <i class="fa-solid fa-triangle-exclamation" aria-hidden="true"></i>
            <span>No se pudo cargar el historial: <?= e($apiError) ?></span>
        </div>
        <?php endif; ?>

        <div class="table-toolbar fade-in">
            <div class="search-field">
                <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
                <input type="search" id="historySearch"
                       placeholder="Buscar por residente, fecha, hora u observaciones..."
                       autocomplete="off" aria-label="Buscar en el historial de accesos">
            </div>
            <span class="results-count" id="historyCount" aria-live="polite">
                <?= count($registros) ?> registro(s)
            </span>
        </div>

        <div class="table-wrapper fade-in">
            <table aria-label="Historial de ingresos y salidas">
                <thead>
                    <tr>
                        <th scope="col">#</th>
                        <th scope="col">Residente</th>
                        <th scope="col">Fecha</th>
                        <th scope="col">Hora Ingreso</th>
                        <th scope="col">Hora Salida</th>
                        <th scope="col">Observaciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($registros)): ?>
                        <?php foreach ($registros as $registro): ?>
                            <?php
                            $search = strtolower(implode(' ', [
                                (string) ($registro['id_ingreso'] ?? ''),
                                (string) ($registro['residente'] ?? ''),
                                (string) ($registro['fecha'] ?? ''),
                                (string) ($registro['h_ingreso'] ?? ''),
                                (string) ($registro['h_salida'] ?? ''),
                                (string) ($registro['observaciones'] ?? ''),
                            ]));
                            ?>
                            <tr data-search="<?= e($search) ?>">
                                <td><span class="cell-code"><?= e($registro['id_ingreso'] ?? '') ?></span></td>
                                <td><strong><?= e($registro['residente'] ?? '') ?></strong></td>
                                <td><?= e($registro['fecha'] ?? '') ?></td>
                                <td><span class="badge badge-success"><?= e($registro['h_ingreso'] ?? '—') ?></span></td>
                                <td><span class="badge badge-accent"><?= e($registro['h_salida'] ?? '—') ?></span></td>
                                <td><?= e($registro['observaciones'] ?? '') ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="table-empty">
                                <i class="fa-solid fa-inbox" aria-hidden="true"></i>
                                <?= $apiError ? 'No se pudo consultar el historial' : 'No se encontraron registros de accesos' ?>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>

</body>
</html>
