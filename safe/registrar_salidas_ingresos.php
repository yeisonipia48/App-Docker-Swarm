<?php
session_start();

if (!isset($_SESSION['usuario']) || !in_array($_SESSION['id_rol'], [1, 2])) {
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
    <title>Registrar Acceso - Safe Residence</title>
    <link rel="stylesheet" href="css/estilos.css">
    <link rel="icon" href="imagenes/logo.ico">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
</head>
<body>

    <?php renderSidebar($_SESSION['id_rol'], 'registrar'); ?>

    <main>
        <?php
        if (isset($_SESSION["d_insertados_ingreso"]) && $_SESSION["d_insertados_ingreso"] == 1) {
            echo "<script>swal('¡Éxito!', 'Registro de acceso creado correctamente', 'success');</script>";
            unset($_SESSION["d_insertados_ingreso"]);
        }
        ?>

        <div class="register-container fade-in">
            <div class="card card-accent">
                <div class="card-body">
                    <h2>
                        <i class="fa-solid fa-right-to-bracket"></i>
                        Registrar Acceso
                    </h2>
                    
                    <form id="formIngreso">
                        <div class="form-group">
                            <label class="form-label" for="fecha">Fecha del Registro</label>
                            <input type="date" id="fecha" required name="fecha">
                        </div>

                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: var(--space-md);">
                            <div class="form-group">
                                <label class="form-label" for="h_ingreso">Hora de Ingreso</label>
                                <input type="time" id="h_ingreso" required name="h_ingreso">
                            </div>
                            
                            <div class="form-group">
                                <label class="form-label" for="h_salida">Hora de Salida</label>
                                <input type="time" id="h_salida" required name="h_salida">
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="Usuario">Residente / Usuario</label>
                            <select id="Usuario" name="id_usuario" required>
                                <option value="">Seleccionar usuario...</option>
                                <?php
                                $url = 'http://api-python:8000/users';
                                $json = @file_get_contents($url);
                                if ($json !== false) {
                                    $usuarios = json_decode($json, true);
                                    if (is_array($usuarios)) {
                                        foreach ($usuarios as $u) {
                                            $id = htmlspecialchars($u["id_usuario"] ?? '');
                                            $nombre = htmlspecialchars(($u["nombres"] ?? '') . ' ' . ($u["apellidos"] ?? ''));
                                            echo "<option value='{$id}'>{$nombre}</option>";
                                        }
                                    }
                                }
                                ?>
                            </select>
                        </div>

                        <button type="submit" class="btn btn-primary mt-lg">
                            <i class="fa-solid fa-check"></i>
                            Registrar Acceso
                        </button>
                    </form>

                    <script>
                        document.getElementById('formIngreso').addEventListener('submit', async (e) => {
                            e.preventDefault();
                            
                            const formData = new FormData(e.target);
                            const data = {
                                fecha: formData.get('fecha'),
                                h_ingreso: formData.get('h_ingreso'),
                                h_salida: formData.get('h_salida'),
                                id_usuario: parseInt(formData.get('id_usuario'))
                            };

                            try {
                                const response = await fetch('registrarIngresos.php', {
                                    method: 'POST',
                                    headers: { 'Content-Type': 'application/json' },
                                    body: JSON.stringify(data)
                                });

                                if (response.ok) {
                                    swal('¡Éxito!', 'Registro de acceso creado correctamente', 'success');
                                    e.target.reset();
                                } else {
                                    const error = await response.json();
                                    swal('Error', error.detail || 'Error al registrar', 'error');
                                }
                            } catch (error) {
                                swal('Error', 'No se pudo conectar con el servidor', 'error');
                            }
                        });
                    </script>
                </div>
            </div>
        </div>
    </main>

</body>
</html>
