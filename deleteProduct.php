<?php
// Ініціалізація
require_once "functions.php";
requireAdmin();
require_once "connect.php";

$message = "";

// Обробка POST
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $productId = 0;
    if (isset($_POST["id"])) {
        $productId = (int)$_POST["id"];
    }

    // Валідація ID
    if ($productId <= 0) {
        $message = "Некоректний ідентифікатор товару.";
    } else {
        // Пошук товару
        $stmtCheck = executePrepared(
            $db,
            "SELECT `image` FROM `products` WHERE `product_id` = ?",
            "i",
            [$productId]
        );

        if ($stmtCheck) {
            $checkResult = mysqli_stmt_get_result($stmtCheck);
            $product = mysqli_fetch_assoc($checkResult);
            mysqli_stmt_close($stmtCheck);

            if (!$product) {
                $message = "Товар не знайдено або він вже був видалений.";
            } else {
                $imgPath = trim((string)$product["image"]);

                // Видалення запису
                $stmtDelete = executePrepared(
                    $db,
                    "DELETE FROM `products` WHERE `product_id` = ?",
                    "i",
                    [$productId]
                );

                if ($stmtDelete) {
                    mysqli_stmt_close($stmtDelete);

                    // Видалення фото
                    deleteProductImage($imgPath);

                    mysqli_close($db);
                    header("Location: admin.php#tab-products");
                    exit;
                } else {
                    $message = "Помилка видалення товару з бази даних.";
                }
            }
        } else {
            $message = "Помилка перевірки товару в базі даних.";
        }
    }
} else {
    $message = "Некоректний метод запиту для видалення товару.";
}

mysqli_close($db);
?>
<!DOCTYPE html>
<html lang="uk">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Видалення товару</title>
    <link rel="stylesheet" href="css/style.css" />
  </head>

  <body>
    <div class="main">
      <!-- Вивід результату -->
      <div class="content">
        <h1 class="page-title">Результат видалення товару</h1>

        <div class="specs-box">
          <p><?php echo htmlspecialchars($message, ENT_QUOTES, "UTF-8"); ?></p><br />
          <a href="admin.php#tab-products" class="btn btn-dark">Повернутися до адмін-панелі</a>
        </div>
      </div>

      <!-- Футер -->
      <div class="footer">© 2026 Грінченко Д.О.</div>
    </div>
  </body>
</html>