<?php
require_once __DIR__ . '/session.php';
start_secure_session();

require_once __DIR__ . '/helper.php';
require_once __DIR__ . '/api_client.php';

if (!isset($_SESSION['usuario']) || !is_admin()) {
    header('Location: index.php');
    exit();
}

header('Cache-Control: no-cache, no-store, must-revalidate');
header('Pragma: no-cache');
header('Expires: 0');

$rolesResult = api_get('/roles');
$roles = $rolesResult['ok'] ? ($rolesResult['data'] ?? []) : [];

$pageTitle = 'Crear Usuario';
$withSweetAlert = true;
include __DIR__ . '/partials/head.php';
?>
<body>

    <?php renderSidebar('nuevo'); ?>

    <main id="main-content">
        <?php
        if (isset($_SESSION['csrf_error'])) {
            echo "<script>swal('Sesión expirada', 'La página expiró por seguridad. Intenta de nuevo.', 'warning');</script>";
            unset($_SESSION['csrf_error']);
        }

        if (isset($_SESSION['u_existente']) && $_SESSION['u_existente'] == 1) {
            echo "<script>swal('Error', 'El usuario, la cédula o el correo ya existen en el sistema', 'error');</script>";
            unset($_SESSION['u_existente']);
        }

        if (isset($_SESSION['password_diferente']) && $_SESSION['password_diferente'] == 1) {
            echo "<script>swal('Error', 'Las contraseñas no coinciden', 'error');</script>";
            unset($_SESSION['password_diferente']);
        }

        if (isset($_SESSION['d_insertados']) && $_SESSION['d_insertados'] == 1) {
            echo "<script>swal('¡Éxito!', 'Usuario creado correctamente', 'success');</script>";
            unset($_SESSION['d_insertados']);
        }

        if (isset($_SESSION['u_error_msg'])) {
            $message = json_encode((string) $_SESSION['u_error_msg'], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);
            echo "<script>swal('Error', {$message}, 'error');</script>";
            unset($_SESSION['u_error_msg']);
        }
        ?>

        <div class="register-container fade-in">
            <div class="card card-accent">
                <div class="card-body">
                    <h2>
                        <i class="fa-solid fa-user-plus" aria-hidden="true"></i>
                        Crear Nuevo Usuario
                    </h2>

                    <form action="crearUsuario.php" method="POST" data-password-form>
                        <?= csrf_field() ?>

                        <div class="form-grid">
                            <div class="form-group">
                                <label class="form-label" for="nombres">Nombres</label>
                                <input type="text" id="nombres" placeholder="Nombres completos" required
                                       name="nombres" maxlength="50" autocomplete="given-name">
                            </div>

                            <div class="form-group">
                                <label class="form-label" for="apellidos">Apellidos</label>
                                <input type="text" id="apellidos" placeholder="Apellidos completos" required
                                       name="apellidos" maxlength="50" autocomplete="family-name">
                            </div>
                        </div>

                        <div class="form-grid">
                            <div class="form-group">
                                <label class="form-label" for="cedula">Cédula</label>
                                <input type="text" id="cedula" placeholder="Número de documento" required
                                       name="cedula" inputmode="numeric" pattern="\d{6,15}" maxlength="15"
                                       autocomplete="off">
                            </div>

                            <div class="form-group">
                                <label class="form-label" for="telefono">Teléfono</label>
                                <input type="tel" id="telefono" placeholder="Número de contacto" required
                                       name="telefono" inputmode="numeric" pattern="\d{7,10}" maxlength="10"
                                       autocomplete="tel">
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="email">Correo Electrónico</label>
                            <input type="email" id="email" placeholder="correo@ejemplo.com" required
                                   name="email" maxlength="100" autocomplete="email">
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="perfil">Rol / Perfil</label>
                            <select id="perfil" name="rol" required>
                                <?php if (empty($roles)): ?>
                                <option value="">No se pudieron cargar los roles</option>
                                <?php else: ?>
                                <?php foreach ($roles as $row): ?>
                                <option value="<?= e($row['id_rol']) ?>"><?= e($row['rol']) ?></option>
                                <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="apartamento">Apartamento</label>
                            <input type="text" id="apartamento" placeholder="Número de apartamento"
                                   name="apartamento" inputmode="numeric" pattern="\d{1,4}" maxlength="4">
                            <p class="form-hint">Opcional. Solo aplica al rol Propietario.</p>
                        </div>

                        <div class="form-grid">
                            <div class="form-group">
                                <label class="form-label" for="usuario">Usuario</label>
                                <input type="text" id="usuario" placeholder="Nombre de usuario" required
                                       name="usuario" minlength="3" maxlength="50"
                                       pattern="[A-Za-z0-9_.-]{3,50}" autocomplete="username"
                                       autocapitalize="none" spellcheck="false">
                            </div>

                            <div class="form-group">
                                <label class="form-label" for="password">Contraseña</label>
                                <div class="password-field">
                                    <input type="password" id="password" placeholder="Mínimo 8 caracteres" required
                                           minlength="8" maxlength="72" name="password"
                                           autocomplete="new-password" aria-describedby="password-hint">
                                    <button type="button" class="password-toggle" aria-label="Mostrar contraseña" aria-pressed="false">
                                        <i class="fa-solid fa-eye" aria-hidden="true"></i>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="c_password">Confirmar Contraseña</label>
                            <div class="password-field">
                                <input type="password" id="c_password" placeholder="Repite la contraseña" required
                                       minlength="8" maxlength="72" name="c_password"
                                       autocomplete="new-password" data-password-confirm>
                                <button type="button" class="password-toggle" aria-label="Mostrar contraseña" aria-pressed="false">
                                    <i class="fa-solid fa-eye" aria-hidden="true"></i>
                                </button>
                            </div>
                            <p class="form-hint" id="password-hint">Entre 8 y 72 caracteres, con al menos una letra y un número.</p>
                        </div>

                        <div class="checkbox-container">
                            <input type="checkbox" id="checkbox1" name="checkbox1" required>
                            <label for="checkbox1">Acepto que mis datos personales sean utilizados de acuerdo a la política de privacidad.</label>
                        </div>

                        <button type="submit" class="btn btn-primary mt-lg">
                            <i class="fa-solid fa-check" aria-hidden="true"></i>
                            Crear Usuario
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </main>

</body>
</html>
