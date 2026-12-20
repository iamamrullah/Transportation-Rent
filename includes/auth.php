<?php

function is_admin(): bool
{
    return isset($_SESSION['admin']['id']);
}

function require_admin(): void
{
    if (!is_admin()) {
        set_flash('error', 'Silakan login terlebih dahulu.');
        redirect('/views/admin/login.php');
    }
}

function logout_admin(): void
{
    unset($_SESSION['admin']);

    $_SESSION = [];

    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();

        setcookie(session_name(), '', [
            'expires' => time() - 42000,
            'path' => $params['path'],
            'domain' => $params['domain'],
            'secure' => $params['secure'],
            'httponly' => $params['httponly'],
            'samesite' => $params['samesite'] ?? 'Lax',
        ]);
    }

    session_destroy();
}