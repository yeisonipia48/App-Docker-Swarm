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
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear Usuario - Safe Residence</title>
    <link rel="stylesheet" href="css/estilos.css">
    <link rel="icon" href="imagenes/logo.ico">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
</head>
<body>

    <?php renderSidebar($_SESSION['id_rol'], 'nuevo'); ?>

    <main>
        <?php
        if (isset($_SESSION["u_existente"]) && $_SESSION["u_existente"] == 1) {
            echo "<script>swal('Error', 'El usuario ya existe en el sistema', 'error');</script>";
            unset($_SESSION["u_existente"]);
        }

        if (isset($_SESSION["password_diferente"]) && $_SESSION["password_diferente"] == 1) {
            echo "<script>swal('Error', 'Las contraseñas no coinciden', 'error');</script>";
            unset($_SESSION["password_diferente"]);
        }

        if (isset($_SESSION["d_insertados"]) && $_SESSION["d_insertados"] == 1) {
            echo "<script>swal('¡Éxito!', 'Usuario creado correctamente', 'success');</script>";
            unset($_SESSION["d_insertados"]);
        }

        if (isset($_SESSION["u_error_api"]) && $_SESSION["u_error_api"] == 1) {
            echo "<script>swal('Error', 'No se pudo conectar con el servicio de usuarios', 'error');</script>";
            unset($_SESSION["u_error_api"]);
        }
        ?>

        <div class="register-container fade-in">
            <div class="card card-accent">
                <div class="card-body">
                    <h2>
                        <i class="fa-solid fa-user-plus"></i>
                        Crear Nuevo Usuario
                    </h2>
                    
                    <form action="crearUsuario.php" method="POST">
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: var(--space-md);">
                            <div class="form-group">
                                <label class="form-label" for="nombres">Nombres</label>
                                <input type="text" id="nombres" placeholder="Nombres completos" required name="nombres">
                            </div>
                            
                            <div class="form-group">
                                <label class="form-label" for="apellidos">Apellidos</label>
                                <input type="text" id="apellidos" placeholder="Apellidos completos" required name="apellidos">
                            </div>
                        </div>

                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: var(--space-md);">
                            <div class="form-group">
                                <label class="form-label" for="cedula">Cédula</label>
                                <input type="number" id="cedula" placeholder="Número de documento" required name="cedula">
                            </div>
                            
                            <div class="form-group">
                                <label class="form-label" for="telefono">Teléfono</label>
                                <input type="number" id="telefono" placeholder="Número de contacto" required name="telefono">
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="email">Correo Electrónico</label>
                            <input type="email" id="email" placeholder="correo@ejemplo.com" required name="email">
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="perfil">Rol / Perfil</label>
                            <select id="perfil" name="rol" required>
                                <?php
                                $stmt = $conn->prepare("SELECT id_rol, rol FROM roles GROUP BY id_rol, rol");
                                $stmt->execute();
                                while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                                    echo "<option value='" . htmlspecialchars($row["id_rol"]) . "'>" . htmlspecialchars($row["rol"]) . "</option>";
                                }
                                $stmt->closeCursor();
                                ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="apartamento">Apartamento</label>
                            <input type="number" id="apartamento" placeholder="Número de apartamento" name="apartamento">
                        </div>

                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: var(--space-md);">
                            <div class="form-group">
                                <label class="form-label" for="usuario">Usuario</label>
                                <input type="text" id="usuario" placeholder="Nombre de usuario" required name="usuario">
                            </div>
                            
                            <div class="form-group">
                                <label class="form-label" for="password">Contraseña</label>
                                <input type="password" id="password" placeholder="Mínimo 6 caracteres" required minlength="6" maxlength="10" name="password">
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="c_password">Confirmar Contraseña</label>
                            <input type="password" id="c_password" placeholder="Repite la contraseña" required name="c_password">
                            <p class="form-hint">La contraseña debe tener entre 6 y 10 caracteres</p>
                        </div>

                        <div class="checkbox-container">
                            <input type="checkbox" id="checkbox1" name="checkbox1" required>
                            <label for="checkbox1">Acepto que mis datos personales sean utilizados de acuerdo a la política de privacidad.</label>
                        </div>

                        <button type="submit" class="btn btn-primary mt-lg">
                            <i class="fa-solid fa-check"></i>
                            Crear Usuario
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </main>

</body>
</html>
