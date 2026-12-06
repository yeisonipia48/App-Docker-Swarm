<?php
require_once __DIR__ . '/session.php';
start_secure_session();
include("helper.php");

if (!isset($_SESSION['usuario'])) {
    header("Location: index.php");
    exit();
}

if (!is_staff()) {
    header("Location: mi_perfil.php");
    exit();
}

header("Cache-Control: no-cache, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

$pageTitle = 'Usuarios';
include __DIR__ . '/partials/head.php';
?>
<body>

    <?php renderSidebar('usuarios'); ?>

    <main id="main-content">
        <div class="page-header fade-in">
            <h1>
                <i class="fa-solid fa-users"></i>
                Gestión de Usuarios
            </h1>
            <div class="page-header-actions">
                <button type="button" id="btnRefresh" class="btn btn-outline" title="Actualizar">
                    <i class="fa-solid fa-rotate"></i>
                    Actualizar
                </button>
                        <?php if (is_admin()): ?>
                <a href="crear_usuario.php" class="btn btn-primary">
                    <i class="fa-solid fa-user-plus"></i>
                    Nuevo Usuario
                </a>
                <?php endif; ?>
            </div>
        </div>

        <div id="statusAlert" class="alert alert-error" role="alert" hidden></div>

        <div class="table-toolbar fade-in">
            <div class="search-field">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input type="search" id="searchInput" placeholder="Buscar por nombre, usuario, cédula, email o rol..." autocomplete="off" aria-label="Buscar usuarios">
            </div>
            <span class="results-count" id="resultsCount" aria-live="polite">Cargando…</span>
        </div>

        <div class="table-wrapper fade-in">
            <table>
                <thead>
                    <tr>
                        <th scope="col">Usuario</th>
                        <th scope="col">Contacto</th>
                        <th scope="col">Documento</th>
                        <th scope="col">Rol</th>
                <?php if (is_admin()): ?>
                        <th scope="col">Acciones</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody id="usersBody">
                    <tr class="skeleton-row">
                        <td colspan="<?= is_admin() ? 5 : 4 ?>">
                            <span class="skeleton-line"></span>
                            <span class="skeleton-line skeleton-line-short"></span>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </main>

    <script>
        const API_URL = 'api_usuarios.php';
        const IS_ADMIN = <?= is_admin() ? 'true' : 'false' ?>;
        const COLUMNS = IS_ADMIN ? 5 : 4;

        const body = document.getElementById('usersBody');
        const count = document.getElementById('resultsCount');
        const alertBox = document.getElementById('statusAlert');
        const searchInput = document.getElementById('searchInput');
        const btnRefresh = document.getElementById('btnRefresh');

        let users = [];

        function escapeHtml(value) {
            return String(value ?? '')
                .replaceAll('&', '&amp;')
                .replaceAll('<', '&lt;')
                .replaceAll('>', '&gt;')
                .replaceAll('"', '&quot;')
                .replaceAll("'", '&#039;');
        }

        function initials(nombres, apellidos) {
            const a = (nombres || '').trim().charAt(0);
            const b = (apellidos || '').trim().charAt(0);
            return escapeHtml((a + b).toUpperCase() || '?');
        }

        function roleBadgeClass(rol) {
            const value = String(rol || '').toLowerCase();
            if (value.includes('admin')) return 'badge-primary';
            if (value.includes('vigilante')) return 'badge-accent';
            if (value.includes('residente') || value.includes('propietario')) return 'badge-success';
            return 'badge-primary';
        }

        function rowHtml(user) {
            const nombreCompleto = `${user.nombres || ''} ${user.apellidos || ''}`.trim();
            const searchable = [
                nombreCompleto, user.usuario, user.cedula, user.email, user.telefono, user.rol
            ].join(' ').toLowerCase();

            const edit = IS_ADMIN
                ? `<td><a href="editar_usuario.php?id=${encodeURIComponent(user.id_usuario)}" class="btn btn-outline btn-icon" title="Editar"><i class="fa-solid fa-pen"></i></a></td>`
                : '';

            return `
                <tr data-search="${escapeHtml(searchable)}">
                    <td>
                        <div class="user-cell">
                            <span class="user-avatar">${initials(user.nombres, user.apellidos)}</span>
                            <span class="user-cell-info">
                                <strong>${escapeHtml(nombreCompleto || 'Sin nombre')}</strong>
                                <small>@${escapeHtml(user.usuario || '')}</small>
                            </span>
                        </div>
                    </td>
                    <td>
                        <div class="contact-cell">
                            <span><i class="fa-solid fa-envelope"></i> ${escapeHtml(user.email || '—')}</span>
                            <span><i class="fa-solid fa-phone"></i> ${escapeHtml(user.telefono || '—')}</span>
                        </div>
                    </td>
                    <td><span class="cell-code">${escapeHtml(user.cedula || '—')}</span></td>
                    <td><span class="badge ${roleBadgeClass(user.rol)}">${escapeHtml(user.rol || 'Sin rol')}</span></td>
                    ${edit}
                </tr>`;
        }

        function render() {
            const term = searchInput.value.trim().toLowerCase();
            const filtered = term
                ? users.filter((u) => {
                    const haystack = [
                        u.nombres, u.apellidos, u.usuario, u.cedula, u.email, u.telefono, u.rol
                    ].join(' ').toLowerCase();
                    return haystack.includes(term);
                })
                : users;

            count.textContent = `${filtered.length} de ${users.length} usuario(s)`;

            if (filtered.length === 0) {
                body.innerHTML = `
                    <tr>
                        <td colspan="${COLUMNS}" class="table-empty">
                            <i class="fa-solid fa-user-slash"></i>
                            ${users.length === 0 ? 'No hay usuarios registrados' : 'Ningún usuario coincide con la búsqueda'}
                        </td>
                    </tr>`;
                return;
            }

            body.innerHTML = filtered.map(rowHtml).join('');
        }

        function showLoading() {
            alertBox.hidden = true;
            count.textContent = 'Cargando…';
            body.innerHTML = `
                <tr class="skeleton-row">
                    <td colspan="${COLUMNS}">
                        <span class="skeleton-line"></span>
                        <span class="skeleton-line skeleton-line-short"></span>
                    </td>
                </tr>`;
        }

        function showError(message) {
            alertBox.hidden = false;
            alertBox.innerHTML = `<i class="fa-solid fa-triangle-exclamation"></i>
                <span>${escapeHtml(message)}</span>
                <button type="button" class="btn btn-outline btn-sm" id="btnRetry">Reintentar</button>`;
            count.textContent = 'Sin datos';
            body.innerHTML = `
                <tr>
                    <td colspan="${COLUMNS}" class="table-empty">
                        <i class="fa-solid fa-plug-circle-xmark"></i>
                        No se pudo cargar la información de usuarios
                    </td>
                </tr>`;
            const retry = document.getElementById('btnRetry');
            if (retry) retry.addEventListener('click', loadUsers);
        }

        async function loadUsers() {
            showLoading();
            try {
                const response = await fetch(API_URL, { headers: { Accept: 'application/json' } });
                const payload = await response.json().catch(() => ({}));

                if (!response.ok) {
                    throw new Error(payload.error || `La API respondió con estado ${response.status}`);
                }

                users = Array.isArray(payload) ? payload : [];
                render();
            } catch (error) {
                showError(error.message || 'No se pudo conectar con el servicio de usuarios');
            }
        }

        searchInput.addEventListener('input', render);
        btnRefresh.addEventListener('click', loadUsers);
        loadUsers();
    </script>

</body>
</html>
