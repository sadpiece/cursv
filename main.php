<?php
// Перевірка доступу
require_once "functions.php";
requireLogin();

// Шапка
$pageTitle = "Головна сторінка";
require_once "header.php";

// Дані слайдера
$sliderSql = "SELECT product_id, product_name, brand, price, old_price, description, slider_desc, image
              FROM products
              WHERE is_slider = 1
              ORDER BY product_id ASC";
$sliderResult = mysqli_query($db, $sliderSql);

$slides = [];
if ($sliderResult) {
    while ($slideRow = mysqli_fetch_assoc($sliderResult)) {
        $slides[] = $slideRow;
    }
}

// Дані товарів
$featuredSql = "SELECT product_id, product_name, brand, price, old_price, is_promo, image
                FROM products
                WHERE is_promo = 1 OR (old_price IS NOT NULL AND old_price > price)
                ORDER BY product_id ASC
                LIMIT 8";
$featuredResult = mysqli_query($db, $featuredSql);

$featuredProducts = [];
if ($featuredResult) {
    while ($productRow = mysqli_fetch_assoc($featuredResult)) {
        $featuredProducts[] = $productRow;
    }
}
?>

      <!-- Основний контент -->
      <div class="content">
        <?php
        // Слайдер
        $slidesCount = count($slides);
        if ($slidesCount > 0) {
            echo "<div class='slider' id='mainSlider'>
                    <div class='slides'>";

            foreach ($slides as $index => $slide) {
                $slideId = (int)$slide["product_id"];
                $slideName = htmlspecialchars((string)$slide["product_name"], ENT_QUOTES, "UTF-8");
                $slideBrand = htmlspecialchars((string)$slide["brand"], ENT_QUOTES, "UTF-8");
                $slideImage = htmlspecialchars((string)$slide["image"], ENT_QUOTES, "UTF-8");
                $slidePriceFormatted = formatPriceWithOld((float)$slide["price"], $slide["old_price"]);

                $rawDesc = (string)$slide["description"];
                if (isset($slide["slider_desc"]) && trim((string)$slide["slider_desc"]) !== "") {
                    $rawDesc = (string)$slide["slider_desc"];
                }
                $slideDesc = htmlspecialchars($rawDesc, ENT_QUOTES, "UTF-8");

                $activeClass = "";
                if ($index === 0) {
                    $activeClass = " active";
                }

                echo "<div class='slide" . $activeClass . "'>
                        <div class='slide-info'>
                          <span class='slide-brand'>" . $slideBrand . "</span>
                          <h2>" . $slideName . "</h2>
                          <p>" . $slideDesc . "</p>
                          <div class='slide-price'>" . $slidePriceFormatted . "</div>
                          <a href='details.php?id=" . $slideId . "' class='btn'>Детальніше</a>
                        </div>
                        <div class='slide-img'>
                          <img src='" . $slideImage . "' alt='" . $slideName . "' />
                        </div>
                      </div>";
            }

            echo "  </div>";

            // Кнопки слайдера
            if ($slidesCount > 1) {
                echo "<button type='button' class='slider-btn prev' id='prevSlideBtn' aria-label='Попередній слайд'>&#10094;</button>
                      <button type='button' class='slider-btn next' id='nextSlideBtn' aria-label='Наступний слайд'>&#10095;</button>
                      <div class='slider-dots' id='sliderDots'>";

                for ($i = 0; $i < $slidesCount; $i++) {
                    $dotClass = "slider-dot";
                    if ($i === 0) {
                        $dotClass .= " active";
                    }
                    echo "<button type='button' class='" . $dotClass . "' data-slide='" . $i . "' aria-label='Слайд " . ($i + 1) . "'></button>";
                }

                echo "</div>";
            }

            echo "</div>";
        }
        ?>

        <!-- Список товарів -->
        <h1 class="page-title">Популярні та акційні пропозиції</h1>

        <?php
        // Картки товарів
        if (count($featuredProducts) > 0) {
            echo "<div class='products-grid'>";

            foreach ($featuredProducts as $row) {
                $prodId = (int)$row["product_id"];
                $prodName = htmlspecialchars((string)$row["product_name"], ENT_QUOTES, "UTF-8");
                $prodBrand = htmlspecialchars((string)$row["brand"], ENT_QUOTES, "UTF-8");
                $prodImage = htmlspecialchars((string)$row["image"], ENT_QUOTES, "UTF-8");

                $price = (float)$row["price"];
                $oldPrice = $row["old_price"];
                $isPromo = (int)$row["is_promo"];

                $priceFormatted = formatPriceWithOld($price, $oldPrice);
                $badgeText = getProductBadge($isPromo, $price, $oldPrice);

                $badgeHtml = "";
                if ($badgeText !== "") {
                    $badgeHtml = "<span class='badge'>" . htmlspecialchars($badgeText, ENT_QUOTES, "UTF-8") . "</span>";
                }

                echo "<div class='product-card'>
                        " . $badgeHtml . "
                        <img src='" . $prodImage . "' alt='" . $prodName . "' />
                        <p class='brand'>" . $prodBrand . "</p>
                        <h3>" . $prodName . "</h3>
                        <div class='price'>" . $priceFormatted . "</div>
                        <a href='details.php?id=" . $prodId . "' class='btn'>Детальніше</a>
                      </div>";
            }

            echo "</div>
                  <div class='catalog-more'>
                    <a href='catalog.php' class='btn btn-dark'>Перейти до всього каталогу</a>
                  </div>";
        } else {
            echo "<div class='specs-box'>
                    <p>Наразі акційних пропозицій немає. Перегляньте повний асортимент у каталозі.</p><br />
                    <a href='catalog.php' class='btn btn-dark'>Відкрити каталог</a>
                  </div>";
        }

        // Закриття БД
        mysqli_close($db);
        ?>
      </div>

      <!-- Футер -->
      <div class="footer">© 2026 Грінченко Д.О.</div>
    </div>

    <!-- Скрипти -->
    <script src="js/slider.js"></script>
  </body>
</html>