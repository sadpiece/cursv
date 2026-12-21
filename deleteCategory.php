<?php
// Ініціалізація
require_once "functions.php";
requireAdmin();
require_once "connect.php";

$message = "";

// Обробка POST
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $categoryId = 0;
    if (isset($_POST["id"])) {
        $categoryId = (int)$_POST["id"];
    }

    // Валідація ID
    if ($categoryId <= 0) {
        $message = "Некоректний ідентифікатор категорії.";
    } else {
        // Перевірка категорії
        $stmtCheck = executePrepared(
            $db,
            "SELECT `category_id` FROM `categories` WHERE `category_id` = ?",
            "i",
            [$categoryId]
        );

        if ($stmtCheck) {
            $checkResult = mysqli_stmt_get_result($stmtCheck);
            $categoryExists = false;
            if ($checkResult && mysqli_num_rows($checkResult) > 0) {
                $categoryExists = true;
            }
            mysqli_stmt_close($stmtCheck);

            if (!$categoryExists) {
                $message = "Категорію не знайдено або вона вже була видалена.";
            } else {
                // Збір зображень
                $imagesToDelete = [];
                $stmtImages = executePrepared(
                    $db,
                    "SELECT `image` FROM `products` WHERE `category_id` = ?",
                    "i",
                    [$categoryId]
                );

                if ($stmtImages) {
                    $imagesResult = mysqli_stmt_get_result($stmtImages);
                    if ($imagesResult) {
                        while ($imgRow = mysqli_fetch_assoc($imagesResult)) {
                            $imgPath = trim((string)$imgRow["image"]);
                            if ($imgPath !== "") {
                                $imagesToDelete[] = $imgPath;
                            }
                        }
                    }
                    mysqli_stmt_close($stmtImages);
                }

                $isDeleted = false;

                // Транзакція видалення
                try {
                    mysqli_begin_transaction($db);

                    $stmtDelProducts = executePrepared(
                        $db,
                        "DELETE FROM `products` WHERE `category_id` = ?",
                        "i",
                        [$categoryId]
                    );

                    $stmtDelCategory = false;
                    if ($stmtDelProducts) {
                        mysqli_stmt_close($stmtDelProducts);
                        $stmtDelCategory = executePrepared(
                            $db,
                            "DELETE FROM `categories` WHERE `category_id` = ?",
                            "i",
                            [$categoryId]
                        );
                    }

                    if ($stmtDelCategory) {
                        mysqli_stmt_close($stmtDelCategory);
                        mysqli_commit($db);
                        $isDeleted = true;
                    } else {
                        mysqli_rollback($db);
                    }
                } catch (mysqli_sql_exception $e) {
                    mysqli_rollback($db);
                    $isDeleted = false;
                }

                if ($isDeleted) {
                    // Видалення файлів
                    foreach ($imagesToDelete as $imgPath) {
                        deleteProductImage($imgPath);
                    }

                    mysqli_close($db);
                    header("Location: admin.php#tab-categories");
                    exit;
                } else {
                    $message = "Помилка видалення категорії з бази даних.";
                }
            }
        } else {
            $message = "Помилка перевірки категорії в базі даних.";
        }
    }
} else {
    $message = "Некоректний метод запиту для видалення категорії.";
}

mysqli_close($db);
?>
<!DOCTYPE html>
<html lang="uk">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Видалення категорії</title>
    <link rel="stylesheet" href="css/style.css" />
  </head>

  <body>
    <div class="main">
      <!-- Вивід результату -->
      <div class="content">
        <h1 class="page-title">Результат видалення категорії</h1>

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