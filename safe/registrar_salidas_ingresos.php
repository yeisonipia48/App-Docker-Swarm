<?php
require_once __DIR__ . '/session.php';
start_secure_session();

require_once __DIR__ . '/helper.php';
require_once __DIR__ . '/api_client.php';

if (!isset($_SESSION['usuario']) || !is_staff()) {
    header('Location: index.php');
    exit();
}

header('Cache-Control: no-cache, no-store, must-revalidate');
header('Pragma: no-cache');
header('Expires: 0');

$usersResult = api_get('/users');
$usuarios = $usersResult['ok'] ? ($usersResult['data'] ?? []) : [];

$residentes = array_values(array_filter($usuarios, static function ($u): bool {
    $rol = strtolower(trim((string) ($u['rol'] ?? '')));
    return in_array($rol, ['residente', 'propietario'], true);
}));

if ($residentes !== []) {
    $usuarios = $residentes;
}

$pageTitle = 'Registrar Acceso';
$withSweetAlert = true;
include __DIR__ . '/partials/head.php';
?>
<body>

    <?php renderSidebar('registrar'); ?>

    <main id="main-content">
        <?php
        if (isset($_SESSION['csrf_error'])) {
            echo "<script>swal('Sesión expirada', 'La página expiró por seguridad. Intenta de nuevo.', 'warning');</script>";
            unset($_SESSION['csrf_error']);
        }

        if (isset($_SESSION['d_insertados_ingreso']) && $_SESSION['d_insertados_ingreso'] == 1) {
            echo "<script>swal('¡Éxito!', 'Registro de acceso creado correctamente', 'success');</script>";
            unset($_SESSION['d_insertados_ingreso']);
        }
        ?>

        <div class="register-container fade-in">
            <div class="card card-accent">
                <div class="card-body">
                    <h2>
                        <i class="fa-solid fa-right-to-bracket" aria-hidden="true"></i>
                        Registrar Acceso
                    </h2>

                    <form id="formIngreso">
                        <div class="form-group">
                            <label class="form-label" for="fecha">Fecha del Registro</label>
                            <input type="date" id="fecha" required name="fecha" value="<?= date('Y-m-d') ?>">
                        </div>

                        <div class="form-grid">
                            <div class="form-group">
                                <label class="form-label" for="h_ingreso">Hora de Ingreso</label>
                                <input type="time" id="h_ingreso" required name="h_ingreso" value="<?= date('H:i') ?>">
                            </div>

                            <div class="form-group">
                                <label class="form-label" for="h_salida">Hora de Salida</label>
                                <input type="time" id="h_salida" name="h_salida">
                                <p class="form-hint">Opcional. Puedes registrar la salida después.</p>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="Usuario">Residente / Usuario</label>
                            <select id="Usuario" name="id_usuario" required>
                                <option value="">Seleccionar usuario...</option>
                                <?php if (empty($usuarios)): ?>
                                <option value="">No se pudieron cargar los usuarios</option>
                                <?php else: ?>
                                <?php foreach ($usuarios as $u): ?>
                                <option value="<?= e($u['id_usuario'] ?? '') ?>">
                                    <?= e(trim(($u['nombres'] ?? '') . ' ' . ($u['apellidos'] ?? '')) . ' — ' . ($u['rol'] ?? '')) ?>
                                </option>
                                <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="observaciones">Observaciones</label>
                            <textarea id="observaciones" name="observaciones" maxlength="500"
                                      placeholder="Detalle opcional del acceso (máx. 500 caracteres)"></textarea>
                        </div>

                        <button type="submit" class="btn btn-primary mt-lg" id="btnRegistrar">
                            <i class="fa-solid fa-check" aria-hidden="true"></i>
                            Registrar Acceso
                        </button>
                    </form>

                    <script>
                        document.getElementById('formIngreso').addEventListener('submit', async (e) => {
                            e.preventDefault();

                            const form = e.target;
                            const button = document.getElementById('btnRegistrar');
                            const csrf = document.querySelector('meta[name="csrf-token"]');
                            const formData = new FormData(form);
                            const data = {
                                fecha: formData.get('fecha'),
                                h_ingreso: formData.get('h_ingreso'),
                                h_salida: formData.get('h_salida') || null,
                                id_usuario: parseInt(formData.get('id_usuario'), 10),
                                observaciones: formData.get('observaciones') || null
                            };

                            button.disabled = true;

                            try {
                                const response = await fetch('registrarIngresos.php', {
                                    method: 'POST',
                                    headers: {
                                        'Content-Type': 'application/json',
                                        'X-CSRF-Token': csrf ? csrf.content : ''
                                    },
                                    body: JSON.stringify(data)
                                });

                                const payload = await response.json().catch(() => ({}));

                                if (response.ok) {
                                    swal('¡Éxito!', 'Registro de acceso creado correctamente', 'success');
                                    form.reset();
                                } else {
                                    swal('Error', payload.error || 'Error al registrar', 'error');
                                }
                            } catch (error) {
                                swal('Error', 'No se pudo conectar con el servidor', 'error');
                            } finally {
                                button.disabled = false;
                            }
                        });
                    </script>
                </div>
            </div>
        </div>
    </main>

</body>
</html>
