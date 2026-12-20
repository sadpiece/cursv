<?php
// Режим помилок
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

// Підключення БД
try {
    $db = mysqli_init();
    mysqli_options($db, MYSQLI_OPT_INT_AND_FLOAT_NATIVE, 1);
    mysqli_real_connect($db, "localhost", "root", "", "shop_db");
    mysqli_set_charset($db, "utf8mb4");
} catch (mysqli_sql_exception $e) {
    die("Помилка підключення до бази даних.");
}