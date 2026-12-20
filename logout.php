<?php
// Старт сесії
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Очищення сесії
$_SESSION = [];

// Видалення cookie
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(),
        "",
        time() - 60 * 60 * 24,
        $params["path"],
        $params["domain"],
        $params["secure"],
        $params["httponly"]
    );
}

// Знищення сесії
session_destroy();

// Перенаправлення
header("Location: authform.php");
exit;