<?php
// Старт сесії
<?php
session_start();

// Очищення сесії
$_SESSION = [];

// Видалення cookie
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

// Знищення сесії
session_destroy();

// Перенаправлення
header("Location: authform.php");
exit;