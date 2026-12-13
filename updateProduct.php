<?php
require_once "functions.php";
requireAdmin();
require_once "connect.php";

$errorMessage = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $productId = getPostInt("productId");
    $productName = getPostString("productName");
    $productBrand = getPostString("productBrand");
    $productCategoryId = getPostInt("productCategoryId");
    $rawProductPrice = getPostString("productPrice");
    $productDesc = getPostString("productDesc");

    if(is_numeric($rawProductPrice)){
        $productPrice = (float)$rawProductPrice;
    }else{
        $productPrice = 0.0;
    }

    $rawOldPrice = getPostString("productOldPrice");
    $oldPriceVal = null;
    if ($rawOldPrice !== "") {
        $oldPriceVal = (float)$rawOldPrice;
    }

    $isSlider = 0;
    if (isset($_POST["isSlider"])) {
        $isSlider = 1;
    }

    $isPromo = 0;
    if (isset($_POST["isPromo"])) {
        $isPromo = 1;
    }

    $rawSliderDesc = getPostString("productSliderDesc");
    $sliderDescVal = null;
    if ($rawSliderDesc !== "") {
        $sliderDescVal = mb_substr($rawSliderDesc, 0, 160, "UTF-8");
    }

    if ($productId <= 0) {
        $errorMessage = "Некоректний ідентифікатор товару.";
    } else {
        $errorMessage = validateProductData(
            $db,
            $productName,
            $productBrand,
            $productCategoryId,
            $productPrice,
            $productDesc
        );
    }

    if ($errorMessage === "" && $oldPriceVal !== null) {
        if ($oldPriceVal <= $productPrice || $oldPriceVal > 10000000) {
            $errorMessage = "Стара ціна має бути більшою за поточну ціну (до 10 000 000 грн).";
        }
    }

    if ($errorMessage === "") {
        $oldImage = "";
        $stmtOldImg = executePrepared(
            $db,
            "SELECT `image` FROM `products` WHERE `product_id` = ?",
            "i",
            [$productId]
        );

        if ($stmtOldImg) {
            $oldImgResult = mysqli_stmt_get_result($stmtOldImg);
            if ($oldImgResult) {
                $oldImgRow = mysqli_fetch_assoc($oldImgResult);
                if ($oldImgRow) {
                    $oldImage = (string)$oldImgRow["image"];
                } else {
                    $errorMessage = "Товар із таким ID не знайдено.";
                }
            }
            mysqli_stmt_close($stmtOldImg);
        } else {
            $errorMessage = "Помилка перевірки товару в базі даних.";
        }
    }

    if ($errorMessage === "") {
        $imageCheck = validateProductImage("productImage", false);

        if (!$imageCheck["ok"]) {
            $errorMessage = $imageCheck["message"];
        } else {
            $imageDbPath = $oldImage;
            $isFileSaved = true;

            if ($imageCheck["hasFile"]) {
                $newImageDbPath = saveProductImage(
                    $imageCheck["tmpName"],
                    $imageCheck["format"],
                    $productId
                );

                if ($newImageDbPath === false) {
                    $errorMessage = "Помилка запису зображення на диск.";
                    $isFileSaved = false;
                } else {
                    if ($oldImage !== "" && $oldImage !== $newImageDbPath) {
                        deleteProductImage($oldImage);
                    }
                    $imageDbPath = $newImageDbPath;
                }
            }

            if ($isFileSaved) {
                $updateQuery = "UPDATE `products`
                                SET `product_name` = ?, `brand` = ?, `category_id` = ?, `image` = ?,
                                    `price` = ?, `old_price` = ?, `is_slider` = ?, `is_promo` = ?,
                                    `slider_desc` = ?, `description` = ?
                                WHERE `product_id` = ?";
                $stmt = executePrepared(
                    $db,
                    $updateQuery,
                    "ssisdsiissi",
                    [$productName, $productBrand, $productCategoryId, $imageDbPath, $productPrice, $oldPriceVal, $isSlider, $isPromo, $sliderDescVal, $productDesc, $productId]
                );

                if ($stmt) {
                    mysqli_stmt_close($stmt);
                    mysqli_close($db);
                    header("Location: admin.php#tab-products");
                    exit;
                } else {
                    $errorMessage = "Помилка оновлення товару в базі даних.";
                }
            }
        }
    }
} else {
    $errorMessage = "Дані товару не передано. Спочатку заповніть форму в адмін-панелі.";
}

mysqli_close($db);
?>
<!DOCTYPE html>
<html lang="uk">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Помилка оновлення товару</title>
    <link rel="stylesheet" href="css/style.css" />
  </head>

  <body>
    <div class="main">
      <div class="content">
        <h1 class="page-title">Помилка оновлення товару</h1>
        <div class="specs-box">
          <p><?php echo htmlspecialchars($errorMessage); ?></p><br />
          <a href="admin.php#tab-products" class="btn btn-dark">Повернутися до адмін-панелі</a>
        </div>
      </div>
      <div class="footer">© 2026 Грінченко Д.О.</div>
    </div>
  </body>
</html>