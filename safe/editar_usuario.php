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

$id_usuario = isset($_GET['id']) ? (int) $_GET['id'] : 0;
if ($id_usuario <= 0) {
    header('Location: consulta_usuarios.php');
    exit();
}

$userResult = api_get('/users/' . $id_usuario);
$usuario = $userResult['ok'] ? $userResult['data'] : null;

if (!$usuario) {
    $pageTitle = 'Usuario no encontrado';
    $withSweetAlert = true;
    include __DIR__ . '/partials/head.php';
    echo '<body><script>window.addEventListener("load",function(){swal("Error","Usuario no encontrado","error").then(function(){window.location.href="consulta_usuarios.php";});});</script></body></html>';
    exit();
}

$rolesResult = api_get('/roles');
$roles = $rolesResult['ok'] ? ($rolesResult['data'] ?? []) : [];

$pageTitle = 'Editar Usuario';
$withSweetAlert = true;
include __DIR__ . '/partials/head.php';
?>
<body>

    <?php renderSidebar('usuarios'); ?>

    <main id="main-content">
        <?php
        if (isset($_SESSION['csrf_error'])) {
            echo "<script>swal('Sesión expirada', 'La página expiró por seguridad. Intenta de nuevo.', 'warning');</script>";
            unset($_SESSION['csrf_error']);
        }

        if (isset($_SESSION['u_update_success']) && $_SESSION['u_update_success'] == 1) {
            echo "<script>swal('¡Éxito!', 'Usuario actualizado correctamente', 'success');</script>";
            unset($_SESSION['u_update_success']);
        }

        if (isset($_SESSION['u_update_msg'])) {
            $message = json_encode((string) $_SESSION['u_update_msg'], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);
            echo "<script>swal('Error', {$message}, 'error');</script>";
            unset($_SESSION['u_update_msg']);
        }
        ?>

        <div class="register-container fade-in">
            <div class="card card-accent">
                <div class="card-body">
                    <h2>
                        <i class="fa-solid fa-user-pen" aria-hidden="true"></i>
                        Editar Usuario
                    </h2>

                    <form action="editarUsuario.php" method="POST">
                        <?= csrf_field() ?>
                        <input type="hidden" id="id_usuario" name="id_usuario" value="<?= e($id_usuario) ?>">

                        <div class="form-grid">
                            <div class="form-group">
                                <label class="form-label" for="nombres">Nombres</label>
                                <input type="text" id="nombres" placeholder="Nombres completos" required
                                       name="nombres" maxlength="50" autocomplete="given-name"
                                       value="<?= e($usuario['nombres'] ?? '') ?>">
                            </div>

                            <div class="form-group">
                                <label class="form-label" for="apellidos">Apellidos</label>
                                <input type="text" id="apellidos" placeholder="Apellidos completos" required
                                       name="apellidos" maxlength="50" autocomplete="family-name"
                                       value="<?= e($usuario['apellidos'] ?? '') ?>">
                            </div>
                        </div>

                        <div class="form-grid">
                            <div class="form-group">
                                <label class="form-label" for="cedula">Cédula</label>
                                <input type="text" id="cedula" placeholder="Número de documento" required
                                       name="cedula" inputmode="numeric" pattern="\d{6,15}" maxlength="15"
                                       autocomplete="off" value="<?= e($usuario['cedula'] ?? '') ?>">
                            </div>

                            <div class="form-group">
                                <label class="form-label" for="telefono">Teléfono</label>
                                <input type="tel" id="telefono" placeholder="Número de contacto" required
                                       name="telefono" inputmode="numeric" pattern="\d{7,10}" maxlength="10"
                                       autocomplete="tel" value="<?= e($usuario['telefono'] ?? '') ?>">
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="email">Correo Electrónico</label>
                            <input type="email" id="email" placeholder="correo@ejemplo.com" required
                                   name="email" maxlength="100" autocomplete="email"
                                   value="<?= e($usuario['email'] ?? '') ?>">
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="perfil">Rol / Perfil</label>
                            <select id="perfil" name="id_rol" required>
                                <?php if (empty($roles)): ?>
                                <option value="">No se pudieron cargar los roles</option>
                                <?php else: ?>
                                <?php foreach ($roles as $row): ?>
                                <option value="<?= e($row['id_rol']) ?>" <?= (isset($usuario['rol']) && $row['rol'] === $usuario['rol']) ? 'selected' : '' ?>><?= e($row['rol']) ?></option>
                                <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="usuario">Nombre de Usuario</label>
                            <input type="text" id="usuario" class="input-readonly"
                                   value="<?= e($usuario['usuario'] ?? '') ?>" readonly>
                            <p class="form-hint">El nombre de usuario no se puede modificar.</p>
                        </div>

                        <div class="form-grid" style="margin-top: var(--space-xl);">
                            <a href="consulta_usuarios.php" class="btn btn-outline" style="text-decoration: none;">
                                <i class="fa-solid fa-arrow-left" aria-hidden="true"></i>
                                Cancelar
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fa-solid fa-check" aria-hidden="true"></i>
                                Guardar Cambios
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </main>

    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
</body>
</html>
