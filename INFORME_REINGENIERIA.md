# Informe de Reingeniería — Módulo "Usuarios"

**Proyecto:** Safe Residence (PHP + FastAPI)
**Técnica de mantenimiento aplicada:** Reingeniería de software
**Alcance:** Módulo de Usuarios (capa visual + manejo de API)

---

## 1. Objetivo

Aplicar reingeniería sobre el módulo de usuarios para mejorar su mantenibilidad,
eliminar duplicación en la capa de presentación y centralizar el consumo de la API,
sin modificar la infraestructura (Docker, MySQL, Terraform) ni el backend Python.

## 2. Diagnóstico (ingeniería inversa)

Antes de intervenir se analizó el código y se encontraron estos problemas:

- La URL del API (`http://api-python:8000`) estaba **hardcodeada en 7 archivos**.
- Cada página consumía la API por su cuenta con `file_get_contents` o `curl_init`,
  sin timeout uniforme ni manejo de errores (varios usaban `@` para silenciar fallos).
- El bloque `<!DOCTYPE> ... <head>` se **repetía en 8 archivos**.
- Dos formularios de usuario consultaban `roles` **directamente a MySQL** (`$conn->prepare`).
- La página de usuarios solo mostraba una tabla; si la API fallaba se veía una tabla vacía.
- El rol Residente/Propietario redirigía a `panelResidente.php`, que **no existía**.

## 3. Reestructuración aplicada

| Acción | Archivo(s) |
|---|---|
| Cliente único del API (URL por `API_URL`, timeout, cURL con fallback a streams, errores uniformes) | `safe/api_client.php` (nuevo) |
| Endpoint intermedio (BFF) para que el navegador consuma usuarios vía JSON | `safe/api_usuarios.php` (nuevo) |
| Cabecera HTML reutilizable | `safe/partials/head.php` (nuevo) |
| Página faltante para rol Residente/Propietario | `safe/panelResidente.php` (nuevo) |
| Refactor de formularios y controladores al cliente API | `crear_usuario.php`, `editar_usuario.php`, `crearUsuario.php`, `editarUsuario.php`, `registrar_salidas_ingresos.php`, `registrarIngresos.php`, `consultar_ingresos_salidas.php` |
| Adopción del partial de cabecera | 8 páginas autenticadas |
| Estilos para buscador, avatares, badges y estados de carga | `safe/css/estilos.css` |

## 4. Ingeniería directa (nueva interfaz)

La vista de usuarios se rediseñó para demostrar el manejo del API:

- **Estado de carga:** filas *skeleton* animadas mientras responde el endpoint.
- **Estado de error:** alerta visible con botón **Reintentar** (antes: tabla vacía silenciosa).
- **Estado vacío:** mensaje diferenciado entre "sin usuarios" y "sin coincidencias".
- **Buscador** en cliente por nombre, usuario, cédula, email, teléfono y rol.
- **Avatares** con iniciales y **badges de rol** con color según el rol.
- **Contador** de resultados y botón **Actualizar**.
- **Responsive:** barra de búsqueda apilada en móvil y tabla con scroll horizontal.

## 5. Métricas antes / después

| Métrica | Antes | Después |
|---|---|---|
| URLs del API hardcodeadas | 7 | 1 (configurable con `API_URL`) |
| Puntos de acceso al API | 7 dispersos | 1 cliente central (`api_client.php`) |
| Definiciones de `<head>` | 8 | 2 (`index.php` + `partials/head.php`) |
| Formularios de usuario con acceso directo a MySQL | 2 | 0 |
| Manejo de error del API | silenciado con `@` | alerta + reintento |
| Estados de UI en Usuarios | 1 (tabla vacía) | 4 (carga, error, vacío, datos) |
| Página para rol Residente/Propietario | inexistente | `panelResidente.php` |

## 6. Verificación

- `php -l` ejecutado sobre los **19 archivos PHP**: sin errores de sintaxis.
- Prueba funcional del cliente con un servidor mock:
  - `GET /users` → `ok=true, status=200`
  - `POST /users` → `ok=true, status=201`
  - `PATCH /users/2` → `ok=true, status=200`
  - `GET /fail` → `ok=false, status=502, error="API caida"`

## 7. Cómo demostrarlo

1. Levantar el stack habitual (`docker stack deploy -c stack.yaml aplicacion`).
2. Abrir **Usuarios**: se observa el estado de carga y luego la tabla con avatares,
   badges y buscador.
3. Detener el servicio de API (`docker service scale aplicacion_api-python=0`) y
   recargar: aparece el estado de error con **Reintentar** en lugar de una tabla vacía.
4. Volver a levantar la API y usar **Reintentar**.

La URL del API puede sobreescribirse sin tocar código agregando la variable de
entorno `API_URL` al servicio `app`.

## 8. Deuda técnica restante (fuera del alcance)

- El login (`procesar_login.php`) y la creación de propietarios/apartamentos
  (`crearUsuario.php`) aún acceden directo a MySQL. El siguiente paso sería moverlos
  a endpoints del API.
- El API Python continúa sin autenticación (mejora recomendada, no requerida aquí).

## 9. Corrección adicional: autorización por nombre de rol

**Síntoma:** un usuario con rol Residente no podía entrar al panel; el login lo
devolvía a `index.php`.

**Causa:** el login y los paneles comparaban contra IDs fijos (`case 3`, `case 4`),
pero en la base de datos el rol Residente tenía `id_rol = 141` (los IDs no son
estables porque dependen del `AUTO_INCREMENT`). El flujo caía en `default`.

**Solución (reingeniería):** se eliminaron los números mágicos. Ahora:

- El login hace `JOIN` con `roles` y guarda el **nombre** del rol en sesión
  (`$_SESSION['rol']`).
- `helper.php` centraliza `current_role()`, `role_is()`, `is_admin()`,
  `is_vigilante()`, `is_residente()` y `panel_home()`.
- Todos los guards y el menú lateral usan esas funciones, sin comparar IDs.

**Verificación:** prueba end-to-end con un usuario Residente temporal:
`POST /procesar_login.php` → `302 Location: panelResidente.php` → el panel responde
con "Panel de Residente". Usuario de prueba eliminado al finalizar.

> Nota: las sesiones abiertas antes del cambio no tienen `$_SESSION['rol']`; basta
> con volver a iniciar sesión.


## 10. Privacidad y autoservicio del residente

**Problema detectado:** cualquier sesión autenticada podía abrir `consulta_usuarios.php`
y `consultar_ingresos_salidas.php`, que mostraban el directorio completo de usuarios y
todo el historial de accesos. Un residente podía ver información de otros residentes
(fuga de información / IDOR).

**Solución aplicada:**

- `consulta_usuarios.php` y `consultar_ingresos_salidas.php` ahora exigen `is_staff()`
  (Administrador o Vigilante). Si un residente entra por URL, se le redirige a su panel.
- `api_usuarios.php` (BFF) filtra en el servidor: para un residente devuelve **solo su
  propio registro**, aunque llame el endpoint directamente.
- Nuevas páginas de autoservicio para el residente:
  - `mi_perfil.php`: ver y editar nombres, apellidos, teléfono y correo.
  - `mis_accesos.php`: ver **únicamente** sus propios ingresos y salidas.
- `actualizar_perfil.php` usa el `id_usuario` de la sesión y solo acepta campos
  permitidos. Ignora `id_rol` y `cedula` enviados por el cliente, evitando escalada de
  privilegios.
- El menú lateral ahora se construye por rol: el residente solo ve *Dashboard*,
  *Mi Perfil* y *Mis Accesos*.
- API: nuevo `GET /users/{id}` y filtro `GET /ingresos?id_usuario=`, y el esquema
  `Ingresos` ahora incluye `id_usuario` para poder filtrar sin exponer datos de otros.

**Verificación end-to-end (usuario Residente temporal):**

| Prueba | Resultado |
|---|---|
| Login residente | `302 → panelResidente.php` |
| Panel muestra Mi Perfil / Mis Accesos / aviso de privacidad | OK |
| `mi_perfil.php` solo muestra sus datos | OK, sin terceros |
| `mis_accesos.php` solo muestra su registro | OK, no ve el ajeno |
| Acceso directo a `consulta_usuarios.php` | `302 → mi_perfil.php` |
| Acceso directo a `consultar_ingresos_salidas.php` | `302 → mis_accesos.php` |
| Acceso directo a `editar_usuario.php` | `302 → index.php` |
| `api_usuarios.php` como residente | 1 registro (el propio) |
| Envío malicioso de `id_rol=1` al editar perfil | Rechazado: `id_rol` sigue en 141 |
| Admin ve directorio e historial completo | OK |

> El stack de producción (`terraform/.../stack.yaml`) expone la API solo con
> `expose: 8000` dentro de la red `safe_net`; el `stack.yaml` local publica `8000`
> únicamente para depuración. Aun así, el control de acceso se aplica en PHP.
>
> Nota: las sesiones anteriores no tienen `id_usuario` en sesión; hay que volver a
> iniciar sesión para usar el autoservicio.
