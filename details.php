<?php
// Ініціалізація
require_once "functions.php";
requireLogin();

$pageTitle = "Детальна інформація про товар";
require_once "header.php";
?>

      <div class="content">
        <?php
        // ID товару
        $productId = 0;
        if (isset($_GET["id"])) {
            $productId = (int)$_GET["id"];
        }

        // Запит товару
        $product = null;
        if ($productId > 0) {
            $sql = "SELECT products.*, categories.category_name
                    FROM products
                    LEFT JOIN categories ON products.category_id = categories.category_id
                    WHERE products.product_id = ?";
            $stmt = executePrepared($db, $sql, "i", [$productId]);

            if ($stmt) {
                $result = mysqli_stmt_get_result($stmt);
                $product = mysqli_fetch_assoc($result);
                mysqli_stmt_close($stmt);
            }
        }

        // Товар відсутній
        if (!$product) {
            echo "<h1 class='page-title'>Товар не знайдено</h1>
                  <div class='specs-box'>
                    <p>На жаль, запитуваний товар не існує або був видалений з каталогу.</p><br />
                    <a href='catalog.php' class='btn btn-dark'>Повернутися до каталогу</a>
                  </div>";
        } else {
            // Підготовка даних
            $prodId = (int)$product["product_id"];
            $prodName = htmlspecialchars((string)$product["product_name"]);
            $prodBrand = htmlspecialchars((string)$product["brand"]);
            $prodImage = htmlspecialchars((string)$product["image"]);
            $prodDesc = nl2br(htmlspecialchars((string)$product["description"]));

            $catId = (int)$product["category_id"];
            $catName = "Каталог товарів";
            $catLink = "catalog.php";

            if (isset($product["category_name"]) && trim((string)$product["category_name"]) !== "") {
                $catName = htmlspecialchars((string)$product["category_name"]);
                $catLink = "catalog.php?category=" . $catId;
            }

            // Ціна, бейдж
            $price = (float)$product["price"];
            $oldPrice = $product["old_price"];
            $isPromo = (int)$product["is_promo"];

            $priceFormatted = formatPriceWithOld($price, $oldPrice);
            $badgeText = getProductBadge($isPromo, $price, $oldPrice);

            $badgeHtml = "";
            $promoStatusText = "Стандартна пропозиція";
            if ($badgeText !== "") {
                $badgeHtml = "<p class='badge'>" . htmlspecialchars($badgeText, ENT_QUOTES, "UTF-8") . "</p>";
                $promoStatusText = $badgeText;
            }

            echo "<!-- Хлібні крихти -->
                  <div class='path'>
                    <a href='main.php'>Головна</a> /
                    <a href='" . $catLink . "'>" . $catName . "</a> /
                    <b>" . $prodName . "</b>
                  </div>

                  <!-- Картка товару -->
                  <div class='product-box'>
                    <!-- Фото -->
                    <div class='product-img'>
                      " . $badgeHtml . "
                      <img src='" . $prodImage . "' alt='" . $prodName . "' />
                    </div>

                    <!-- Опис -->
                    <div class='product-info'>
                      <p class='brand'>Виробник: " . $prodBrand . " | Код товару: #" . $prodId . "</p>
                      <h1>" . $prodName . "</h1>
                      <p class='stock-status'>В наявності</p>

                      <div class='product-price'>
                        " . $priceFormatted . "
                      </div>

                      <p class='short-desc'>" . $prodDesc . "</p>

                      <div class='product-actions'>
                        <a href='catalog.php' class='btn btn-dark'>Повернутися до каталогу</a>
                      </div>

                      <!-- Доставка -->
                      <ul class='delivery-list'>
                        <li><strong>Доставка:</strong> Нова Пошта, Укрпошта, кур'єр (1-3 дні).</li>
                        <li><strong>Оплата:</strong> Карткою онлайн або при отриманні у відділенні.</li>
                        <li><strong>Гарантія:</strong> Офіційна гарантія від виробника.</li>
                      </ul>
                    </div>
                  </div>

                  <!-- Характеристики -->
                  <div class='specs-box'>
                    <h2>Основні характеристики</h2>
                    <table class='specs-table'>
                      <tr>
                        <td class='spec-name'>Виробник</td>
                        <td class='spec-value'>" . $prodBrand . "</td>
                      </tr>
                      <tr>
                        <td class='spec-name'>Категорія</td>
                        <td class='spec-value'>" . $catName . "</td>
                      </tr>
                      <tr>
                        <td class='spec-name'>Код товару в каталозі</td>
                        <td class='spec-value'>#" . $prodId . "</td>
                      </tr>
                      <tr>
                        <td class='spec-name'>Статус пропозиції</td>
                        <td class='spec-value'>" . $promoStatusText . "</td>
                      </tr>
                      <tr>
                        <td class='spec-name'>Гарантія</td>
                        <td class='spec-value'>Від 12 до 36 місяців (офіційна від виробника)</td>
                      </tr>
                    </table>
                  </div>";
        }

        // Закриття БД
        mysqli_close($db);
        ?>
      </div>

      <!-- Футер -->
      <div class="footer">© 2026 Грінченко Д.О.</div>
    </div>
  </body>
</html>