<?php
session_save_path(__DIR__ . DIRECTORY_SEPARATOR . 'sessions');
session_start();

$_SESSION = [];

if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
    setcookie(session_name(), '', time() - 42000, '/');
}

session_destroy();
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header("Location: index.php");
exit();
?>
