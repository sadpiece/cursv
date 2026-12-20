<?php
// Ініціалізація
require_once "functions.php";
requireAdmin();
require_once "connect.php";

$message = "";

// Обробка POST
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $categoryName = getPostString("categoryName");
    $nameLen = mb_strlen($categoryName, "UTF-8");

    // Валідація назви
    if ($categoryName === "") {
        $message = "Введіть назву категорії.";
    } elseif ($nameLen < 2 || $nameLen > 60) {
        $message = "Назва категорії має містити від 2 до 60 символів.";
    } else {
        // Перевірка дублікату
        $stmtCheck = executePrepared(
            $db,
            "SELECT `category_id` FROM `categories` WHERE LOWER(`category_name`) = ?",
            "s",
            [mb_strtolower($categoryName, "UTF-8")]
        );

        if ($stmtCheck) {
            $checkResult = mysqli_stmt_get_result($stmtCheck);
            $categoryExists = false;
            if ($checkResult && mysqli_num_rows($checkResult) > 0) {
                $categoryExists = true;
            }
            mysqli_stmt_close($stmtCheck);

            if ($categoryExists) {
                $message = "Категорія з такою назвою вже існує.";
            } else {
                // Збереження категорії
                $stmtInsert = executePrepared(
                    $db,
                    "INSERT INTO `categories` (`category_name`) VALUES (?)",
                    "s",
                    [$categoryName]
                );

                if ($stmtInsert) {
                    mysqli_stmt_close($stmtInsert);
                    mysqli_close($db);
                    header("Location: admin.php#tab-categories");
                    exit;
                } else {
                    $message = "Помилка збереження категорії в базу даних.";
                }
            }
        } else {
            $message = "Помилка перевірки категорії в базі даних.";
        }
    }
} else {
    $message = "Дані не передано. Спочатку заповніть форму додавання категорії.";
}

mysqli_close($db);
?>
<!DOCTYPE html>
<html lang="uk">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Додавання категорії</title>
    <link rel="stylesheet" href="css/style.css" />
  </head>

  <body>
    <div class="main">
      <!-- Вивід результату -->
      <div class="content">
        <h1 class="page-title">Результат додавання категорії</h1>

        <div class="specs-box">
          <p><?php echo htmlspecialchars($message, ENT_QUOTES, "UTF-8"); ?></p><br />
          <a href="admin.php#tab-categories" class="btn btn-dark">Повернутися до адмін-панелі</a>
        </div>
      </div>

      <!-- Футер -->
      <div class="footer">© 2026 Грінченко Д.О.</div>
    </div>
  </body>
</html>