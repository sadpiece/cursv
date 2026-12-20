<?php
// Ініціалізація
require_once "functions.php";
requireAdmin();

$pageTitle = "Адмін-панель";
$extraCss = "css/admin.css";
require_once "header.php";

// Запит товарів
$productsSql = "SELECT products.product_id, products.image, products.product_name, products.brand, products.category_id, products.price,
                       products.old_price, products.is_slider, products.is_promo,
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

// Запит категорій
$categoriesSql = "SELECT categories.category_id, categories.category_name,
                         COUNT(products.product_id) AS products_count
                  FROM categories
                  LEFT JOIN products ON categories.category_id = products.category_id
                  GROUP BY categories.category_id, categories.category_name
                  ORDER BY categories.category_id ASC";
$categoriesResult = mysqli_query($db, $categoriesSql);

$categories = [];
if ($categoriesResult) {
    while ($categoryRow = mysqli_fetch_assoc($categoriesResult)) {
        $categories[] = $categoryRow;
    }
}

$totalCategories = count($categories);

echo "<div class='content'>
        <h1 class='page-title'>Панель адміністратора</h1>

        <!-- Вкладки -->
        <div class='admin-tabs'>
          <button type='button' class='tab-btn active' data-tab='tab-info'>Загальна інформація</button>
          <button type='button' class='tab-btn' data-tab='tab-categories'>Керування категоріями</button>
          <button type='button' class='tab-btn' data-tab='tab-products'>Керування товарами</button>
        </div>

        <!-- Загальна інформація -->
        <div id='tab-info' class='admin-panel active'>
          <div class='admin-box'>
            <h2>Зведення по каталогу</h2>
            <p>Кількість товарів у базі даних: <strong>" . $totalProducts . "</strong></p>
            <p>Кількість категорій: <strong>" . $totalCategories . "</strong></p>
          </div>
        </div>

        <!-- Вкладка категорій -->
        <div id='tab-categories' class='admin-panel'>
          <!-- Форма категорії -->
          <div class='admin-box'>
            <h2>Додати нову категорію</h2>
            <form id='categoryForm' action='addCategory.php' method='POST'>
              <div class='form-group'>
                <label for='categoryName'>Назва категорії:</label>
                <input type='text' id='categoryName' name='categoryName' maxlength='60' placeholder='Наприклад: Електрочайники' />
                <p id='categoryNameError' class='error'></p>
              </div>
              <button type='submit' class='btn'>Додати категорію</button>
            </form>
          </div>

          <!-- Таблиця категорій -->
          <h2 class='admin-subtitle'>Список категорій</h2>
          <div class='table-box'>
            <table class='admin-table' id='categoriesTable'>
              <thead>
                <tr>
                  <th>ID</th>
                  <th>Назва категорії</th>
                  <th>Товарів</th>
                  <th>Дії</th>
                </tr>
              </thead>
              <tbody>";

// Рядки категорій
if ($totalCategories > 0) {
    foreach ($categories as $category) {
        $categoryId = (int)$category["category_id"];
        $categoryName = htmlspecialchars((string)$category["category_name"], ENT_QUOTES, "UTF-8");
        $productsCount = (int)$category["products_count"];

        if ($productsCount > 0) {
            $confirmMsg = "Увага! У цій категорії є товари у кількості: " . $productsCount . ". Вони також будуть видалені. Продовжити?";
        } else {
            $confirmMsg = "Видалити цю категорію?";
        }

        echo "<tr>
                <td>" . $categoryId . "</td>
                <td>" . $categoryName . "</td>
                <td>" . $productsCount . "</td>
                <td>
                  <a href='editCategory.php?id=" . $categoryId . "' class='btn-small btn-edit'>Редагувати</a>
                  <form action='deleteCategory.php' method='POST' class='confirm-delete-form' data-confirm='" . htmlspecialchars($confirmMsg, ENT_QUOTES, "UTF-8") . "'>
                    <input type='hidden' name='id' value='" . $categoryId . "' />
                    <button type='submit' class='btn-small btn-delete'>Видалити</button>
                  </form>
                </td>
              </tr>";
    }
} else {
    echo "<tr><td colspan='4'>Категорій у базі даних поки немає.</td></tr>";
}

echo "        </tbody>
            </table>
          </div>
        </div>

        <!-- Вкладка товарів -->
        <div id='tab-products' class='admin-panel'>
          <!-- Форма товару -->
          <div class='admin-box'>
            <h2>Додати новий товар</h2>
            <form id='productForm' action='addProduct.php' method='POST' enctype='multipart/form-data'>
              <div class='admin-form-grid'>
                <div class='form-group'>
                  <label for='productName'>Назва товару:</label>
                  <input type='text' id='productName' name='productName' maxlength='100' />
                  <p class='error' id='productNameError'></p>
                </div>

                <div class='form-group'>
                  <label for='productBrand'>Виробник:</label>
                  <input type='text' id='productBrand' name='productBrand' maxlength='60' />
                  <p class='error' id='productBrandError'></p>
                </div>

                <div class='form-group'>
                  <label for='productCategoryId'>Категорія:</label>
                  <select id='productCategoryId' name='productCategoryId'>
                    <option value=''>Оберіть категорію</option>";

// Опції категорій
foreach ($categories as $category) {
    $categoryId = (int)$category["category_id"];
    $categoryName = htmlspecialchars((string)$category["category_name"], ENT_QUOTES, "UTF-8");
    echo "<option value='" . $categoryId . "'>" . $categoryName . "</option>";
}

echo "            </select>
                  <p class='error' id='productCategoryIdError'></p>
                </div>

                <div class='form-group'>
                  <label for='productPrice'>Ціна (грн):</label>
                  <input type='number' id='productPrice' name='productPrice' step='0.01' min='0.01' max='10000000' />
                  <p class='error' id='productPriceError'></p>
                </div>

                <div class='form-group'>
                  <label for='productOldPrice'>Стара ціна (необов'язково):</label>
                  <input type='number' id='productOldPrice' name='productOldPrice' step='0.01' min='0.01' max='10000000' placeholder='Немає' />
                  <p class='error' id='productOldPriceError'></p>
                </div>

                <div class='form-group'>
                  <label for='productSliderDesc'>Текст для слайдера (необов'язково):</label>
                  <input type='text' id='productSliderDesc' name='productSliderDesc' maxlength='160' />
                  <p class='error'></p>
                </div>
              </div>

              <div class='form-group checkbox-group'>
                <label><input type='checkbox' name='isSlider' value='1' /> Показувати товар у слайдері</label>
                &nbsp;&nbsp;&nbsp;
                <label><input type='checkbox' name='isPromo' value='1' /> Позначити як «Хіт продажу»</label>
              </div>

              <div class='form-group'>
                <label for='productDesc'>Короткий опис:</label>
                <textarea id='productDesc' name='productDesc' rows='3' maxlength='2000'></textarea>
                <p class='error' id='productDescError'></p>
              </div>

              <div class='form-group'>
                <label for='productImage'>Фото товару:</label>
                <input type='file' id='productImage' name='productImage' accept='image/*' />
                <p class='error' id='productImageError'></p>
              </div>

              <button type='submit' class='btn'>Додати товар</button>
            </form>
          </div>

          <!-- Список товарів -->
          <div class='admin-box'>
            <h2>Список товарів</h2>

            <!-- Фільтри -->
            <div class='filter-bar'>
              <div class='search-form'>
                <input type='text' id='productsSearchInput' placeholder='Пошук за назвою товару...' />
              </div>

              <div class='filter-form'>
                <label for='productsBrandFilter'>Виробник:</label>
                <select id='productsBrandFilter'>
                  <option value='all'>Усі виробники</option>";

// Фільтр виробників
foreach ($brands as $brandItem) {
    $safeBrand = htmlspecialchars($brandItem, ENT_QUOTES, "UTF-8");
    echo "<option value='" . $safeBrand . "'>" . $safeBrand . "</option>";
}

echo "          </select>

                <label for='productsCategoryFilter'>Категорія:</label>
                <select id='productsCategoryFilter'>
                  <option value='all'>Усі категорії</option>";

// Фільтр категорій
foreach ($categories as $category) {
    echo "<option value='" . (int)$category["category_id"] . "'>" . htmlspecialchars((string)$category["category_name"], ENT_QUOTES, "UTF-8") . "</option>";
}

echo "          </select>
                <button type='button' id='resetProductsBtn' class='btn btn-dark'>Скинути</button>
              </div>
            </div>

            <!-- Таблиця товарів -->
            <div class='table-box'>
              <table class='admin-table' id='productsTable'>
                <thead>
                  <tr>
                    <th>ID</th>
                    <th>Фото</th>
                    <th>Назва</th>
                    <th>Виробник</th>
                    <th>Категорія</th>
                    <th>Ціна</th>
                    <th>Позначки</th>
                    <th>Дії</th>
                  </tr>
                </thead>
                <tbody>";

// Рядки товарів
if ($totalProducts > 0) {
    foreach ($products as $row) {
        $productId = (int)$row["product_id"];
        $productCategoryId = (int)$row["category_id"];
        $productName = htmlspecialchars((string)$row["product_name"], ENT_QUOTES, "UTF-8");
        $productBrand = htmlspecialchars((string)$row["brand"], ENT_QUOTES, "UTF-8");
        $productCategoryName = htmlspecialchars((string)$row["category_name"], ENT_QUOTES, "UTF-8");
        $productImage = htmlspecialchars((string)$row["image"], ENT_QUOTES, "UTF-8");
        $priceVal = (float)$row["price"];

        $priceCellHtml = formatPrice($priceVal);
        if ($row["old_price"] !== null && (float)$row["old_price"] > $priceVal) {
            $priceCellHtml .= "<br /><small><s class='old-price'>" . formatPrice($row["old_price"]) . "</s></small>";
        }

        $tags = [];
        if ((int)$row["is_slider"] === 1) {
            $tags[] = "Слайдер";
        }
        if ((int)$row["is_promo"] === 1) {
            $tags[] = "Хіт";
        }

        $tagsText = "—";
        if (count($tags) > 0) {
            $tagsText = implode(", ", $tags);
        }

        echo "<tr data-name='" . $productName . "' data-brand='" . $productBrand . "' data-category-id='" . $productCategoryId . "'>
                <td>" . $productId . "</td>
                <td><img src='" . $productImage . "' width='60' alt='Фото' /></td>
                <td>" . $productName . "</td>
                <td>" . $productBrand . "</td>
                <td>" . $productCategoryName . "</td>
                <td>" . $priceCellHtml . "</td>
                <td>" . $tagsText . "</td>
                <td>
                  <a href='details.php?id=" . $productId . "' target='_blank' class='btn-small btn-view'>Детальніше</a>
                  <a href='editProduct.php?id=" . $productId . "' class='btn-small btn-edit'>Редагувати</a>
                  <form action='deleteProduct.php' method='POST' class='confirm-delete-form' data-confirm='Видалити цей товар?'>
                    <input type='hidden' name='id' value='" . $productId . "' />
                    <button type='submit' class='btn-small btn-delete'>Видалити</button>
                  </form>
                </td>
              </tr>";
    }
    echo "<tr id='noProductsResults' style='display:none;'><td colspan='8'>За вашим запитом товарів не знайдено.</td></tr>";
} else {
    echo "<tr><td colspan='8'>Товарів у базі даних поки немає.</td></tr>";
}

echo "          </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>

      <!-- Футер -->
      <div class='footer'>© 2026 Грінченко Д.О.</div>
    </div>";

mysqli_close($db);
?>
    <script src="js/admin.js"></script>
  </body>
</html>