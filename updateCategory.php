<?php
require_once "functions.php";
requireAdmin();
require_once "connect.php";

$errorMessage = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $categoryId = getPostInt("categoryId");
    $categoryName = getPostString("categoryName");

    if ($categoryId <= 0) {
        $errorMessage = "Некоректний ідентифікатор категорії.";
    } else {
        $errorMessage = validateCategoryData($db, $categoryName, $categoryId);
    }

    if ($errorMessage === "") {
        $stmt = executePrepared(
            $db,
            "UPDATE `categories` SET `category_name` = ? WHERE `category_id` = ?",
            "si",
            [$categoryName, $categoryId]
        );

        if ($stmt) {
            mysqli_stmt_close($stmt);
            mysqli_close($db);
            header("Location: admin.php#tab-categories");
            exit;
        } else {
            $errorMessage = "Помилка оновлення категорії в базі даних.";
        }
    }
} else {
    $errorMessage = "Дані категорії не передано.";
}

mysqli_close($db);
?>
<!DOCTYPE html>
<html lang="uk">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Помилка оновлення категорії</title>
    <link rel="stylesheet" href="css/style.css" />
  </head>

  <body>
    <div class="main">
      <div class="content">
        <h1 class="page-title">Помилка оновлення категорії</h1>
        <div class="specs-box">
          <p><?php echo htmlspecialchars($errorMessage); ?></p><br />
          <a href="admin.php#tab-categories" class="btn btn-dark">Повернутися до адмін-панелі</a>
        </div>
      </div>
      <div class="footer">© 2026 Грінченко Д.О.</div>
    </div>
  </body>
</html>