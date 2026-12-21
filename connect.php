<?php
// Режим помилок
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

// Підключення БД
try {
    $db = mysqli_connect("localhost", "root", "", "shop_db");
    mysqli_set_charset($db, "utf8mb4");
} catch (mysqli_sql_exception $e) {
    die("Помилка підключення до бази даних.");
}


