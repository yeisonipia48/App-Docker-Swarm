<?php

/**
 * Inicio de sesión endurecido.
 *
 * - Cookie HttpOnly + SameSite=Lax (Secure automático bajo HTTPS).
 * - Modo estricto para no aceptar IDs de sesión inventados.
 * - Expiración por inactividad de 30 minutos.
 * - Rotación periódica del ID de sesión.
 */
function start_secure_session(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }

    $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (string) ($_SERVER['SERVER_PORT'] ?? '') === '443';

    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');
    ini_set('session.cookie_httponly', '1');
    ini_set('session.gc_maxlifetime', '1800');

    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'domain' => '',
        'secure' => $https,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);

    session_name('SAFERESIDENCE_SESSID');
    session_start();

    $timeout = 1800;
    if (isset($_SESSION['last_activity']) && time() - (int) $_SESSION['last_activity'] > $timeout) {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }
        session_destroy();
        session_start();
    }

    $_SESSION['last_activity'] = time();

    if (!isset($_SESSION['created_at'])) {
        $_SESSION['created_at'] = time();
    } elseif (time() - (int) $_SESSION['created_at'] > 300) {
        session_regenerate_id(true);
        $_SESSION['created_at'] = time();
    }
}
