<?php
require_once __DIR__ . '/session.php';
start_secure_session();

require_once __DIR__ . '/helper.php';
require_once __DIR__ . '/api_client.php';

if (!isset($_SESSION['usuario'])) {
    header('Location: index.php');
    exit();
}

header('Cache-Control: no-cache, no-store, must-revalidate');
header('Pragma: no-cache');
header('Expires: 0');

$userResult = api_get('/users/' . current_user_id());
$perfil = $userResult['ok'] ? $userResult['data'] : null;
$apiError = $userResult['ok'] ? null : $userResult['error'];

$pageTitle = 'Mi Perfil';
$withSweetAlert = true;
include __DIR__ . '/partials/head.php';
?>
<body>

    <?php renderSidebar('perfil'); ?>

    <main id="main-content">
        <?php if (isset($_SESSION['csrf_error'])): ?>
        <div class="alert alert-error" role="alert">
            <i class="fa-solid fa-triangle-exclamation" aria-hidden="true"></i>
            <span>La página expiró por seguridad. Intenta de nuevo.</span>
        </div>
        <?php unset($_SESSION['csrf_error']); ?>
        <?php endif; ?>

        <?php if (isset($_SESSION['perfil_success'])): ?>
        <div class="alert alert-success" role="status">
            <i class="fa-solid fa-circle-check" aria-hidden="true"></i>
            <span>Datos actualizados correctamente.</span>
        </div>
        <?php unset($_SESSION['perfil_success']); ?>
        <?php endif; ?>

        <?php if (isset($_SESSION['perfil_error'])): ?>
        <div class="alert alert-error" role="alert">
            <i class="fa-solid fa-triangle-exclamation" aria-hidden="true"></i>
            <span><?= e($_SESSION['perfil_error']) ?></span>
        </div>
        <?php unset($_SESSION['perfil_error']); ?>
        <?php endif; ?>

        <?php if (isset($_SESSION['password_success'])): ?>
        <div class="alert alert-success" role="status">
            <i class="fa-solid fa-lock" aria-hidden="true"></i>
            <span>Contraseña actualizada correctamente.</span>
        </div>
        <?php unset($_SESSION['password_success']); ?>
        <?php endif; ?>

        <?php if (isset($_SESSION['password_error'])): ?>
        <div class="alert alert-error" role="alert">
            <i class="fa-solid fa-triangle-exclamation" aria-hidden="true"></i>
            <span><?= e($_SESSION['password_error']) ?></span>
        </div>
        <?php unset($_SESSION['password_error']); ?>
        <?php endif; ?>

        <?php if ($apiError): ?>
        <div class="alert alert-error" role="alert">
            <i class="fa-solid fa-plug-circle-xmark" aria-hidden="true"></i>
            <span>No se pudo cargar tu perfil: <?= e($apiError) ?></span>
        </div>
        <?php endif; ?>

        <div class="page-header fade-in">
            <h1>
                <i class="fa-solid fa-id-card" aria-hidden="true"></i>
                Mi Perfil
            </h1>
        </div>

        <?php if ($perfil): ?>
        <div class="register-container fade-in">
            <div class="card card-accent">
                <div class="card-body">
                    <h2>
                        <i class="fa-solid fa-user-pen" aria-hidden="true"></i>
                        Datos personales
                    </h2>

                    <form action="actualizar_perfil.php" method="POST">
                        <?= csrf_field() ?>

                        <div class="form-grid">
                            <div class="form-group">
                                <label class="form-label" for="nombres">Nombres</label>
                                <input type="text" id="nombres" name="nombres" maxlength="50" required
                                       autocomplete="given-name" value="<?= e($perfil['nombres'] ?? '') ?>">
                            </div>

                            <div class="form-group">
                                <label class="form-label" for="apellidos">Apellidos</label>
                                <input type="text" id="apellidos" name="apellidos" maxlength="50" required
                                       autocomplete="family-name" value="<?= e($perfil['apellidos'] ?? '') ?>">
                            </div>
                        </div>

                        <div class="form-grid">
                            <div class="form-group">
                                <label class="form-label" for="telefono">Teléfono</label>
                                <input type="tel" id="telefono" name="telefono" maxlength="10" inputmode="numeric"
                                       pattern="\d{7,10}" autocomplete="tel"
                                       value="<?= e($perfil['telefono'] ?? '') ?>">
                            </div>

                            <div class="form-group">
                                <label class="form-label" for="email">Correo electrónico</label>
                                <input type="email" id="email" name="email" maxlength="100" required
                                       autocomplete="email" value="<?= e($perfil['email'] ?? '') ?>">
                            </div>
                        </div>

                        <div class="form-grid">
                            <div class="form-group">
                                <label class="form-label" for="cedula">Cédula</label>
                                <input type="text" id="cedula" class="input-readonly"
                                       value="<?= e($perfil['cedula'] ?? '') ?>" readonly>
                                <p class="form-hint">La cédula solo puede cambiarla un administrador.</p>
                            </div>

                            <div class="form-group">
                                <label class="form-label" for="usuario">Usuario</label>
                                <input type="text" id="usuario" class="input-readonly"
                                       value="<?= e($perfil['usuario'] ?? '') ?>" readonly>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="rol">Rol</label>
                            <input type="text" id="rol" class="input-readonly"
                                   value="<?= e($perfil['rol'] ?? '') ?>" readonly>
                        </div>

                        <button type="submit" class="btn btn-primary mt-lg">
                            <i class="fa-solid fa-check" aria-hidden="true"></i>
                            Guardar cambios
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="register-container fade-in" style="margin-top: var(--space-xl);">
            <div class="card card-accent">
                <div class="card-body">
                    <h2>
                        <i class="fa-solid fa-lock" aria-hidden="true"></i>
                        Cambiar contraseña
                    </h2>

                    <form action="cambiar_password.php" method="POST" data-password-form>
                        <?= csrf_field() ?>

                        <div class="form-group">
                            <label class="form-label" for="current_password">Contraseña actual</label>
                            <div class="password-field">
                                <input type="password" id="current_password" name="current_password" required
                                       maxlength="72" autocomplete="current-password">
                                <button type="button" class="password-toggle" aria-label="Mostrar contraseña" aria-pressed="false">
                                    <i class="fa-solid fa-eye" aria-hidden="true"></i>
                                </button>
                            </div>
                        </div>

                        <div class="form-grid">
                            <div class="form-group">
                                <label class="form-label" for="new_password">Nueva contraseña</label>
                                <div class="password-field">
                                    <input type="password" id="new_password" name="new_password" required
                                           minlength="8" maxlength="72" autocomplete="new-password"
                                           aria-describedby="password-hint">
                                    <button type="button" class="password-toggle" aria-label="Mostrar contraseña" aria-pressed="false">
                                        <i class="fa-solid fa-eye" aria-hidden="true"></i>
                                    </button>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="form-label" for="confirm_password">Confirmar nueva contraseña</label>
                                <div class="password-field">
                                    <input type="password" id="confirm_password" name="confirm_password" required
                                           minlength="8" maxlength="72" autocomplete="new-password"
                                           data-password-confirm>
                                    <button type="button" class="password-toggle" aria-label="Mostrar contraseña" aria-pressed="false">
                                        <i class="fa-solid fa-eye" aria-hidden="true"></i>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <p class="form-hint" id="password-hint">Entre 8 y 72 caracteres, con al menos una letra y un número.</p>

                        <button type="submit" class="btn btn-primary mt-lg">
                            <i class="fa-solid fa-key" aria-hidden="true"></i>
                            Cambiar contraseña
                        </button>
                    </form>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </main>

</body>
</html>
