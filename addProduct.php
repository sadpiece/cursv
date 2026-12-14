<?php
require_once "functions.php";
require_once "connect.php";
requireAdmin();

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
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

    $nameLen = mb_strlen($productName, "UTF-8");
    $brandLen = mb_strlen($brand, "UTF-8");
    $descLen = mb_strlen($description, "UTF-8");
    $sliderDescLen = 0;
    if ($sliderDesc !== null) {
        $sliderDescLen = mb_strlen($sliderDesc, "UTF-8");
    }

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
    } elseif (!isset($_FILES["productImage"]) || $_FILES["productImage"]["error"] === UPLOAD_ERR_NO_FILE) {
        $message = "Оберіть фото товару.";
    } elseif ($_FILES["productImage"]["error"] !== UPLOAD_ERR_OK) {
        $message = "Помилка завантаження файлу зображення.";
    } else {
        $maxBytes = 5 * 1024 * 1024;
        $tmpPath = $_FILES["productImage"]["tmp_name"];
        $fileSize = (int)$_FILES["productImage"]["size"];

        $allowedMimeTypes = [
            "image/jpeg" => "jpg",
            "image/png" => "png",
            "image/webp" => "webp",
            "image/gif" => "gif"
        ];

        $detectedMime = "";
        if (is_uploaded_file($tmpPath)) {
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            if ($finfo) {
                $mimeResult = finfo_file($finfo, $tmpPath);
                if (is_string($mimeResult)) {
                    $detectedMime = $mimeResult;
                }
                finfo_close($finfo);
            }
        }

        if ($fileSize <= 0 || $fileSize > $maxBytes) {
            $message = "Розмір зображення не повинен перевищувати 5 Мбайт.";
        } elseif (!isset($allowedMimeTypes[$detectedMime])) {
            $message = "Дозволено завантажувати лише зображення формату JPG, PNG, WEBP або GIF.";
        } else {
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
                $uploadDir = "uploads";
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0755, true);
                }

                $extension = $allowedMimeTypes[$detectedMime];
                $fileName = uniqid("prod_", true) . "." . $extension;
                $targetPath = $uploadDir . "/" . $fileName;

                if (!move_uploaded_file($tmpPath, $targetPath)) {
                    $message = "Не вдалося зберегти файл зображення на сервері.";
                } else {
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
                            $targetPath
                        ]
                    );

                    if ($stmtInsert) {
                        mysqli_stmt_close($stmtInsert);
                        mysqli_close($db);
                        header("Location: admin.php#tab-products");
                        exit;
                    } else {
                        if (is_file($targetPath)) {
                            unlink($targetPath);
                        }
                        $message = "Помилка збереження товару в базу даних.";
                    }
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
      <div class="content">
        <h1 class="page-title">Результат додавання товару</h1>

        <div class="specs-box">
          <p><?php echo htmlspecialchars($message, ENT_QUOTES, "UTF-8"); ?></p><br />
          <a href="admin.php#tab-products" class="btn btn-dark">Повернутися до адмін-панелі</a>
        </div>
      </div>

      <div class="footer">© 2026 Грінченко Д.О.</div>
    </div>
  </body>
</html>