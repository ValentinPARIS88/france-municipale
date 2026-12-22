<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$_SESSION = [];
if (ini_get('session.use_cookies')) {
    $parametres_cookie = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 42000,
        $parametres_cookie['path'],
        $parametres_cookie['domain'],
        $parametres_cookie['secure'],
        $parametres_cookie['httponly']
    );
}
session_destroy();
header("Location: /france-municipale/");
exit;