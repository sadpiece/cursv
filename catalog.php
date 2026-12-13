<?php
require_once "functions.php";
requireLogin();

$pageTitle = "Каталог товарів";
require_once "header.php";

$selectedCategory = 0;
if (isset($_GET["category"])) {
    $selectedCategory = (int)$_GET["category"];
}

$categoriesSql = "SELECT category_id, category_name
                  FROM categories
                  ORDER BY category_id ASC";
$categoriesResult = mysqli_query($db, $categoriesSql);

$categories = [];
if ($categoriesResult) {
    while ($categoryRow = mysqli_fetch_assoc($categoriesResult)) {
        $categories[] = $categoryRow;
    }
}

$productsSql = "SELECT products.product_id, products.product_name, products.brand, products.category_id,
                       products.price, products.old_price, products.is_promo, products.image,
                       categories.category_name
                FROM products
                LEFT JOIN categories ON products.category_id = categories.category_id
                ORDER BY products.product_id ASC";
$productsResult = mysqli_query($db, $productsSql);

$products = [];
$brandsMap = [];

if ($productsResult) {
    while ($row = mysqli_fetch_assoc($productsResult)) {
        $products[] = $row;

        $brandName = trim((string)$row["brand"]);
        $brandKey = mb_strtolower($brandName, "UTF-8");
        if ($brandName !== "" && !isset($brandsMap[$brandKey])) {
            $brandsMap[$brandKey] = $brandName;
        }
    }
}

$brands = array_values($brandsMap);
sort($brands);
$totalProducts = count($products);
?>

      <div class="content">
        <h1 class="page-title">Каталог товарів</h1>

        <div class="filter-bar">
          <div class="search-form">
            <input type="text" id="catalogSearchInput" placeholder="Пошук за назвою товару..." />
            <button type="button" id="catalogSearchBtn" class="btn">Знайти</button>
          </div>

          <div class="filter-form">
            <label for="catalogCategoryFilter">Категорія:</label>
            <select id="catalogCategoryFilter">
              <option value="all">Усі категорії</option>
              <?php
              foreach ($categories as $category) {
                  $catId = (int)$category["category_id"];
                  $catName = htmlspecialchars((string)$category["category_name"], ENT_QUOTES, "UTF-8");
                  $selectedAttr = "";
                  if ($selectedCategory === $catId) {
                      $selectedAttr = " selected";
                  }
                  echo "<option value='" . $catId . "'" . $selectedAttr . ">" . $catName . "</option>";
              }
              ?>
            </select>

            <label for="catalogBrandFilter">Виробник:</label>
            <select id="catalogBrandFilter">
              <option value="all">Усі виробники</option>
              <?php
              foreach ($brands as $brandItem) {
                  $safeBrand = htmlspecialchars($brandItem, ENT_QUOTES, "UTF-8");
                  echo "<option value='" . $safeBrand . "'>" . $safeBrand . "</option>";
              }
              ?>
            </select>

            <label for="catalogSortSelect">Сортування:</label>
            <select id="catalogSortSelect">
              <option value="default">За замовчуванням</option>
              <option value="price-asc">Від дешевших до дорожчих</option>
              <option value="price-desc">Від дорожчих до дешевших</option>
              <option value="name-asc">За назвою (А–Я)</option>
            </select>

            <button type="button" id="catalogFilterBtn" class="btn btn-dark">Фільтрувати</button>
            <button type="button" id="resetCatalogBtn" class="btn btn-dark">Скинути</button>
          </div>
        </div>

        <?php
        if ($totalProducts > 0) {
            echo "<div class='products-grid' id='catalogGrid'>";

            $visibleOnLoad = 0;

            foreach ($products as $row) {
                $prodId = (int)$row["product_id"];
                $catId = (int)$row["category_id"];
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

                $cardStyle = "";
                if ($selectedCategory > 0 && $catId !== $selectedCategory) {
                    $cardStyle = " style='display:none;'";
                } else {
                    $visibleOnLoad++;
                }

                echo "<div class='product-card' data-id='" . $prodId . "' data-name='" . $prodName . "' data-brand='" . $prodBrand . "' data-category-id='" . $catId . "' data-price='" . $price . "'" . $cardStyle . ">
                        " . $badgeHtml . "
                        <img src='" . $prodImage . "' alt='" . $prodName . "' />
                        <p class='brand'>" . $prodBrand . "</p>
                        <h3>" . $prodName . "</h3>
                        <div class='price'>" . $priceFormatted . "</div>
                        <a href='details.php?id=" . $prodId . "' class='btn'>Детальніше</a>
                      </div>";
            }

            echo "</div>";

            $noResultsStyle = " style='display:none;'";
            if ($visibleOnLoad === 0) {
                $noResultsStyle = "";
            }
            echo "<div id='noCatalogResults' class='specs-box'" . $noResultsStyle . ">
                    <p>За вашим запитом товарів не знайдено.</p>
                  </div>";
        } else {
            echo "<div class='specs-box'>
                    <p>Товарів у каталозі поки немає.</p>
                  </div>";
        }

        mysqli_close($db);
        ?>
      </div>

      <div class="footer">© 2026 Грінченко Д.О.</div>
    </div>

    <script src="js/catalog.js"></script>
  </body>
</html>