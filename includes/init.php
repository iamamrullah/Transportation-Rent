<?php

ini_set('session.use_strict_mode', '1');
ini_set('session.use_only_cookies', '1');

$isSecure = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';

session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'secure' => $isSecure,
    'httponly' => true,
    'samesite' => 'Lax',
]);

session_start();

require_once __DIR__ . '/helpers.php';

require_once __DIR__ . '/csrf.php';
verify_csrf();

require_once __DIR__ . '/database.php';

require_once __DIR__ . '/auth.php';