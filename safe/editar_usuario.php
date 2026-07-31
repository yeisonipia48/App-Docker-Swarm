<?php
session_start();

if (!isset($_SESSION['usuario']) || $_SESSION['id_rol'] != 1) {
    header("Location: index.php");
    exit();
}

include("conecta.php");
include("helper.php");

header("Cache-Control: no-cache, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

$id_usuario = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id_usuario <= 0) {
    header("Location: consulta_usuarios.php");
    exit();
}

$usuario = null;
$url = 'http://api-python:8000/users';
$json = @file_get_contents($url);
if ($json !== false) {
    $usuarios = json_decode($json, true);
    if (is_array($usuarios)) {
        foreach ($usuarios as $u) {
            if (isset($u['id_usuario']) && intval($u['id_usuario']) === $id_usuario) {
                $usuario = $u;
                break;
            }
        }
    }
}

if (!$usuario) {
    echo "<script src='https://unpkg.com/sweetalert/dist/sweetalert.min.js'></script>";
    echo "<script>window.addEventListener('load',function(){swal('Error','Usuario no encontrado','error').then(function(){window.location.href='consulta_usuarios.php';});});</script>";
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Usuario - Safe Residence</title>
    <link rel="stylesheet" href="css/estilos.css">
    <link rel="icon" href="imagenes/logo.ico">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
</head>
<body>

    <?php renderSidebar($_SESSION['id_rol'], 'usuarios'); ?>

    <main>
        <?php
        if (isset($_SESSION["u_update_success"]) && $_SESSION["u_update_success"] == 1) {
            echo "<script>swal('¡Éxito!', 'Usuario actualizado correctamente', 'success');</script>";
            unset($_SESSION["u_update_success"]);
        }

        if (isset($_SESSION["u_update_error"]) && $_SESSION["u_update_error"] == 1) {
            echo "<script>swal('Error', 'No se pudo actualizar el usuario', 'error');</script>";
            unset($_SESSION["u_update_error"]);
        }
        ?>

        <div class="register-container fade-in">
            <div class="card card-accent">
                <div class="card-body">
                    <h2>
                        <i class="fa-solid fa-user-pen"></i>
                        Editar Usuario
                    </h2>
                    
                    <form action="editarUsuario.php" method="POST">
                        <input type="hidden" id="id_usuario" name="id_usuario" value="<?= $id_usuario ?>">
                        
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: var(--space-md);">
                            <div class="form-group">
                                <label class="form-label" for="nombres">Nombres</label>
                                <input type="text" id="nombres" placeholder="Nombres completos" required name="nombres" value="<?= htmlspecialchars($usuario['nombres'] ?? '') ?>">
                            </div>
                            
                            <div class="form-group">
                                <label class="form-label" for="apellidos">Apellidos</label>
                                <input type="text" id="apellidos" placeholder="Apellidos completos" required name="apellidos" value="<?= htmlspecialchars($usuario['apellidos'] ?? '') ?>">
                            </div>
                        </div>

                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: var(--space-md);">
                            <div class="form-group">
                                <label class="form-label" for="cedula">Cédula</label>
                                <input type="number" id="cedula" placeholder="Número de documento" required name="cedula" value="<?= htmlspecialchars($usuario['cedula'] ?? '') ?>">
                            </div>
                            
                            <div class="form-group">
                                <label class="form-label" for="telefono">Teléfono</label>
                                <input type="number" id="telefono" placeholder="Número de contacto" required name="telefono" value="<?= htmlspecialchars($usuario['telefono'] ?? '') ?>">
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="email">Correo Electrónico</label>
                            <input type="email" id="email" placeholder="correo@ejemplo.com" required name="email" value="<?= htmlspecialchars($usuario['email'] ?? '') ?>">
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="perfil">Rol / Perfil</label>
                            <select id="perfil" name="id_rol" required>
                                <?php
                                $stmt = $conn->prepare("select id_rol, rol from roles");
                                $stmt->execute();
                                while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                                    $selected = (isset($usuario['rol']) && $row["rol"] === $usuario['rol']) ? "selected" : "";
                                    echo "<option value='" . htmlspecialchars($row["id_rol"]) . "' " . $selected . ">" . htmlspecialchars($row["rol"]) . "</option>";
                                }
                                ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="usuario">Nombre de Usuario</label>
                            <input type="text" id="usuario" placeholder="Nombre de usuario" readonly style="background: var(--color-surface); cursor: not-allowed;" value="<?= htmlspecialchars($usuario['usuario'] ?? '') ?>">
                            <p class="form-hint">El nombre de usuario no se puede modificar</p>
                        </div>

                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: var(--space-md); margin-top: var(--space-xl);">
                            <a href="consulta_usuarios.php" class="btn btn-outline" style="text-decoration: none;">
                                <i class="fa-solid fa-arrow-left"></i>
                                Cancelar
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fa-solid fa-check"></i>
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
