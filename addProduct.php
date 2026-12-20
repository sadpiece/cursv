<?php
// Ініціалізація
require_once "functions.php";
requireAdmin();
require_once "connect.php";

$message = "";

// Обробка POST
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Дані форми
    $formData = getProductFormData();

    $productName = $formData["product_name"];
    $brand = $formData["brand"];
    $categoryId = $formData["category_id"];
    $price = $formData["price"];
    $oldPrice = $formData["old_price"];
    $sliderDesc = $formData["slider_desc"];
    $isSlider = $formData["is_slider"];
    $isPromo = $formData["is_promo"];
    $description = $formData["description"];

    // Довжина полів
    $nameLen = mb_strlen($productName, "UTF-8");
    $brandLen = mb_strlen($brand, "UTF-8");
    $descLen = mb_strlen($description, "UTF-8");
    $sliderDescLen = 0;
    if ($sliderDesc !== null) {
        $sliderDescLen = mb_strlen($sliderDesc, "UTF-8");
    }

    // Валідація полів
    if ($nameLen < 2 || $nameLen > 100) {
        $message = "Назва товару має містити від 2 до 100 символів.";
    } elseif ($brandLen < 2 || $brandLen > 60) {
        $message = "Назва виробника має містити від 2 до 60 символів.";
    } elseif ($categoryId <= 0) {
        $message = "Оберіть категорію зі списку.";
    } elseif ($price <= 0 || $price > 10000000) {
        $message = "Ціна має бути в межах від 0.01 до 10 000 000 грн.";
    } elseif ($oldPrice !== null && ($oldPrice <= $price || $oldPrice > 10000000)) {
        $message = "Стара ціна має бути більшою за поточну ціну та не перевищувати 10 000 000 грн.";
    } elseif ($sliderDescLen > 160) {
        $message = "Текст для слайдера не повинен перевищувати 160 символів.";
    } elseif ($descLen < 5 || $descLen > 2000) {
        $message = "Опис має містити від 5 до 2000 символів.";
    } else {
        // Перевірка фото
        $productImageFile = null;
        if (isset($_FILES["productImage"])) {
            $productImageFile = $_FILES["productImage"];
        }
        $uploadCheck = validateProductImage($productImageFile, true);

        if (!$uploadCheck["success"]) {
            $message = $uploadCheck["error"];
        } else {
            // Перевірка категорії
            $stmtCat = executePrepared(
                $db,
                "SELECT `category_id` FROM `categories` WHERE `category_id` = ?",
                "i",
                [$categoryId]
            );

            $categoryExists = false;
            if ($stmtCat) {
                $catResult = mysqli_stmt_get_result($stmtCat);
                if ($catResult && mysqli_num_rows($catResult) > 0) {
                    $categoryExists = true;
                }
                mysqli_stmt_close($stmtCat);
            }

            if (!$categoryExists) {
                $message = "Обрана категорія не існує в базі даних.";
            } else {
                // Додавання товару
                $emptyImage = "";
                $sqlInsert = "INSERT INTO `products`
                              (`product_name`, `brand`, `category_id`, `price`, `old_price`, `slider_desc`, `is_slider`, `is_promo`, `description`, `image`)
                              VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

                $stmtInsert = executePrepared(
                    $db,
                    $sqlInsert,
                    "ssiddsiiss",
                    [
                        $productName,
                        $brand,
                        $categoryId,
                        $price,
                        $oldPrice,
                        $sliderDesc,
                        $isSlider,
                        $isPromo,
                        $description,
                        $emptyImage
                    ]
                );

                if ($stmtInsert) {
                    $newProductId = (int)mysqli_insert_id($db);
                    mysqli_stmt_close($stmtInsert);

                    // Збереження фото
                    $targetPath = saveProductImage(
                        $uploadCheck["tmp_name"],
                        $uploadCheck["extension"],
                        $newProductId
                    );

                    if ($targetPath !== false) {
                        // Оновлення шляху
                        $stmtUpdateImage = executePrepared(
                            $db,
                            "UPDATE `products` SET `image` = ? WHERE `product_id` = ?",
                            "si",
                            [$targetPath, $newProductId]
                        );

                        if ($stmtUpdateImage) {
                            mysqli_stmt_close($stmtUpdateImage);
                            mysqli_close($db);
                            header("Location: admin.php#tab-products");
                            exit;
                        } else {
                            // Відкат запису
                            deleteProductImage($targetPath);
                            $stmtCleanup = executePrepared(
                                $db,
                                "DELETE FROM `products` WHERE `product_id` = ?",
                                "i",
                                [$newProductId]
                            );
                            if ($stmtCleanup) {
                                mysqli_stmt_close($stmtCleanup);
                            }
                            $message = "Помилка оновлення шляху зображення в базі даних.";
                        }
                    } else {
                        // Відкат запису
                        $stmtCleanup = executePrepared(
                            $db,
                            "DELETE FROM `products` WHERE `product_id` = ?",
                            "i",
                            [$newProductId]
                        );
                        if ($stmtCleanup) {
                            mysqli_stmt_close($stmtCleanup);
                        }
                        $message = "Не вдалося зберегти файл зображення на сервері.";
                    }
                } else {
                    $message = "Помилка збереження товару в базу даних.";
                }
            }
        }
    }
} else {
    $message = "Дані не передано. Спочатку заповніть форму додавання товару.";
}

mysqli_close($db);
?>
<!DOCTYPE html>
<html lang="uk">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Додавання товару</title>
    <link rel="stylesheet" href="css/style.css" />
  </head>

  <body>
    <div class="main">
      <!-- Вивід результату -->
      <div class="content">
        <h1 class="page-title">Результат додавання товару</h1>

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