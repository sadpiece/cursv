<?php
// Ініціалізація
require_once "functions.php";
requireAdmin();
require_once "connect.php";

$message = "";
$productId = 0;

// ID товару
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (isset($_POST["id"])) {
        $productId = (int)$_POST["id"];
    }
} elseif (isset($_GET["id"])) {
    $productId = (int)$_GET["id"];
}

$submittedData = null;

// Обробка POST
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Дані форми
    $formData = getProductFormData();
    $submittedData = $formData;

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
    if ($productId <= 0) {
        $message = "Некоректний ідентифікатор товару.";
    } elseif ($nameLen < 2 || $nameLen > 100) {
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
        // Перевірка товару
        $stmtExisting = executePrepared(
            $db,
            "SELECT `image` FROM `products` WHERE `product_id` = ?",
            "i",
            [$productId]
        );

        $existingProduct = null;
        if ($stmtExisting) {
            $existingResult = mysqli_stmt_get_result($stmtExisting);
            $existingProduct = mysqli_fetch_assoc($existingResult);
            mysqli_stmt_close($stmtExisting);
        }

        if (!$existingProduct) {
            $message = "Товар не знайдено або він вже був видалений.";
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
                // Завантаження фото
                $oldImagePath = trim((string)$existingProduct["image"]);
                $newImagePath = $oldImagePath;
                $hasNewUpload = false;
                $fileError = false;

                $productImageFile = null;
                if (isset($_FILES["productImage"])) {
                    $productImageFile = $_FILES["productImage"];
                }

                $uploadCheck = validateProductImage($productImageFile, false);
                if (!$uploadCheck["success"]) {
                    $message = $uploadCheck["error"];
                    $fileError = true;
                } elseif ($uploadCheck["has_file"]) {
                    $savedPath = saveProductImage(
                        $uploadCheck["tmp_name"],
                        $uploadCheck["extension"],
                        $productId
                    );

                    if ($savedPath === false) {
                        $message = "Не вдалося зберегти файл зображення на сервері.";
                        $fileError = true;
                    } else {
                        $newImagePath = $savedPath;
                        $hasNewUpload = true;
                    }
                }

                // Оновлення товару
                if (!$fileError) {
                    $sqlUpdate = "UPDATE `products`
                                  SET `product_name` = ?, `brand` = ?, `category_id` = ?, `price` = ?,
                                      `old_price` = ?, `slider_desc` = ?, `is_slider` = ?, `is_promo` = ?,
                                      `description` = ?, `image` = ?
                                  WHERE `product_id` = ?";

                    $stmtUpdate = executePrepared(
                        $db,
                        $sqlUpdate,
                        "ssiddsiissi",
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
                            $newImagePath,
                            $productId
                        ]
                    );

                    if ($stmtUpdate) {
                        mysqli_stmt_close($stmtUpdate);

                        // Видалення старого
                        if ($hasNewUpload && $oldImagePath !== "" && $oldImagePath !== $newImagePath) {
                            deleteProductImage($oldImagePath);
                        }

                        mysqli_close($db);
                        header("Location: admin.php#tab-products");
                        exit;
                    } else {
                        // Відкат фото
                        if ($hasNewUpload && $newImagePath !== $oldImagePath) {
                            deleteProductImage($newImagePath);
                        }
                        $message = "Помилка оновлення товару в базі даних.";
                    }
                }
            }
        }
    }
}

// Запит товару
$product = null;
if ($productId > 0) {
    $stmtGet = executePrepared(
        $db,
        "SELECT `product_id`, `product_name`, `brand`, `category_id`, `price`, `old_price`,
                `slider_desc`, `is_slider`, `is_promo`, `description`, `image`
         FROM `products`
         WHERE `product_id` = ?",
        "i",
        [$productId]
    );

    if ($stmtGet) {
        $resultGet = mysqli_stmt_get_result($stmtGet);
        $product = mysqli_fetch_assoc($resultGet);
        mysqli_stmt_close($stmtGet);
    }
}

// Шапка сторінки
$pageTitle = "Редагування товару";
$extraCss = "css/admin.css";
require_once "header.php";
?>

      <div class="content">
        <?php
        // Товар відсутній
        if (!$product) {
            echo "<h1 class='page-title'>Товар не знайдено</h1>
                  <div class='specs-box'>
                    <p>Запитуваний товар не знайдено або він був видалений.</p><br />
                    <a href='admin.php#tab-products' class='btn btn-dark'>Повернутися до адмін-панелі</a>
                  </div>";
        } else {
            // Підготовка даних
            $currentName = (string)$product["product_name"];
            $currentBrand = (string)$product["brand"];
            $currentCategoryId = (int)$product["category_id"];
            $currentPrice = (string)$product["price"];
            $currentOldPrice = "";
            if ($product["old_price"] !== null) {
                $currentOldPrice = (string)$product["old_price"];
            }
            $currentSliderDesc = "";
            if ($product["slider_desc"] !== null) {
                $currentSliderDesc = (string)$product["slider_desc"];
            }
            $currentIsSlider = (int)$product["is_slider"];
            $currentIsPromo = (int)$product["is_promo"];
            $currentDescription = (string)$product["description"];
            $currentImage = htmlspecialchars((string)$product["image"], ENT_QUOTES, "UTF-8");

            // Збереження вводу
            if ($submittedData !== null) {
                $currentName = $submittedData["product_name"];
                $currentBrand = $submittedData["brand"];
                $currentCategoryId = $submittedData["category_id"];
                if (isset($_POST["productPrice"])) {
                    $currentPrice = trim((string)$_POST["productPrice"]);
                }
                if (isset($_POST["productOldPrice"])) {
                    $currentOldPrice = trim((string)$_POST["productOldPrice"]);
                }
                if ($submittedData["slider_desc"] !== null) {
                    $currentSliderDesc = $submittedData["slider_desc"];
                } else {
                    $currentSliderDesc = "";
                }
                $currentIsSlider = $submittedData["is_slider"];
                $currentIsPromo = $submittedData["is_promo"];
                $currentDescription = $submittedData["description"];
            }

            // Екранування даних
            $safeName = htmlspecialchars($currentName, ENT_QUOTES, "UTF-8");
            $safeBrand = htmlspecialchars($currentBrand, ENT_QUOTES, "UTF-8");
            $safePrice = htmlspecialchars($currentPrice, ENT_QUOTES, "UTF-8");
            $safeOldPrice = htmlspecialchars($currentOldPrice, ENT_QUOTES, "UTF-8");
            $safeSliderDesc = htmlspecialchars($currentSliderDesc, ENT_QUOTES, "UTF-8");
            $safeDescription = htmlspecialchars($currentDescription, ENT_QUOTES, "UTF-8");

            $isSliderChecked = "";
            if ($currentIsSlider === 1) {
                $isSliderChecked = " checked";
            }

            $isPromoChecked = "";
            if ($currentIsPromo === 1) {
                $isPromoChecked = " checked";
            }

            echo "<h1 class='page-title'>Редагування товару #" . (int)$product["product_id"] . "</h1>";

            // Повідомлення помилки
            if ($message !== "") {
                echo "<div class='specs-box'>
                        <p class='error'>" . htmlspecialchars($message, ENT_QUOTES, "UTF-8") . "</p>
                      </div>";
            }

            // Форма редагування
            echo "<div class='admin-box'>
                    <h2>Зміна даних товару</h2>
                    <form id='productForm' data-edit='true' action='editProduct.php?id=" . (int)$product["product_id"] . "' method='POST' enctype='multipart/form-data'>
                      <input type='hidden' name='id' value='" . (int)$product["product_id"] . "' />

                      <div class='admin-form-grid'>
                        <div class='form-group'>
                          <label for='productName'>Назва товару:</label>
                          <input type='text' id='productName' name='productName' maxlength='100' value='" . $safeName . "' />
                          <p class='error' id='productNameError'></p>
                        </div>

                        <div class='form-group'>
                          <label for='productBrand'>Виробник:</label>
                          <input type='text' id='productBrand' name='productBrand' maxlength='60' value='" . $safeBrand . "' />
                          <p class='error' id='productBrandError'></p>
                        </div>

                        <div class='form-group'>
                          <label for='productCategoryId'>Категорія:</label>
                          <select id='productCategoryId' name='productCategoryId'>
                            <option value=''>Оберіть категорію</option>";

            // Опції категорій
            foreach ($navCategories as $category) {
                $catId = (int)$category["category_id"];
                $catName = htmlspecialchars((string)$category["category_name"], ENT_QUOTES, "UTF-8");
                $selectedAttr = "";
                if ($currentCategoryId === $catId) {
                    $selectedAttr = " selected";
                }
                echo "<option value='" . $catId . "'" . $selectedAttr . ">" . $catName . "</option>";
            }

            echo "        </select>
                          <p class='error' id='productCategoryIdError'></p>
                        </div>

                        <div class='form-group'>
                          <label for='productPrice'>Ціна (грн):</label>
                          <input type='number' id='productPrice' name='productPrice' step='0.01' min='0.01' max='10000000' value='" . $safePrice . "' />
                          <p class='error' id='productPriceError'></p>
                        </div>

                        <div class='form-group'>
                          <label for='productOldPrice'>Стара ціна (необов'язково):</label>
                          <input type='number' id='productOldPrice' name='productOldPrice' step='0.01' min='0.01' max='10000000' value='" . $safeOldPrice . "' placeholder='Немає' />
                          <p class='error' id='productOldPriceError'></p>
                        </div>

                        <div class='form-group'>
                          <label for='productSliderDesc'>Текст для слайдера (необов'язково):</label>
                          <input type='text' id='productSliderDesc' name='productSliderDesc' maxlength='160' value='" . $safeSliderDesc . "' />
                          <p class='error'></p>
                        </div>
                      </div>

                      <div class='form-group checkbox-group'>
                        <label><input type='checkbox' name='isSlider' value='1'" . $isSliderChecked . " /> Показувати товар у слайдері</label>
                        &nbsp;&nbsp;&nbsp;
                        <label><input type='checkbox' name='isPromo' value='1'" . $isPromoChecked . " /> Позначити як «Хіт продажу»</label>
                      </div>

                      <div class='form-group'>
                        <label for='productDesc'>Короткий опис:</label>
                        <textarea id='productDesc' name='productDesc' rows='3' maxlength='2000'>" . $safeDescription . "</textarea>
                        <p class='error' id='productDescError'></p>
                      </div>

                      <!-- Поточне фото -->
                      <div class='form-group'>
                        <p>Поточне фото товару:</p>
                        <img src='" . $currentImage . "' width='120' alt='Поточне фото товару' />
                      </div>

                      <!-- Нове фото -->
                      <div class='form-group'>
                        <label for='productImage'>Нове фото товару (необов'язково):</label>
                        <input type='file' id='productImage' name='productImage' accept='image/*' />
                        <p class='error' id='productImageError'></p>
                      </div>

                      <button type='submit' class='btn'>Зберегти зміни</button>
                      <a href='admin.php#tab-products' class='btn btn-dark'>Скасувати</a>
                    </form>
                  </div>";
        }

        // Закриття БД
        mysqli_close($db);
        ?>
      </div>

      <!-- Футер -->
      <div class="footer">© 2026 Грінченко Д.О.</div>
    </div>

    <script src="js/admin.js"></script>
  </body>
</html>