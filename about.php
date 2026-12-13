<?php
$pageTitle = "Про нас та контакти";
require_once "header.php";
?>

      <div class="content">
        <h1 class="page-title">Про нас та контакти</h1>

        <div class="about-info">
          <h2>Інтернет-магазин побутової техніки</h2>
          <p>Ми спеціалізуємося на продажі сучасної та надійної побутової техніки для кухні, прибирання оселі та щоденного комфорту. Уся продукція проходить перевірку якості та має офіційну гарантію від виробника.</p>

          <?php
          $categories = [];
          $catResult = mysqli_query($db, "SELECT `category_id`, `category_name` FROM `categories` ORDER BY `category_id` ASC");
          if ($catResult) {
              while ($row = mysqli_fetch_assoc($catResult)) {
                  $categories[] = $row;
              }
          }

          $brands = [];
          $brandResult = mysqli_query($db, "SELECT DISTINCT `brand` FROM `products` WHERE `brand` <> '' ORDER BY `brand` ASC");
          if ($brandResult) {
              while ($row = mysqli_fetch_assoc($brandResult)) {
                  $brands[] = htmlspecialchars((string)$row["brand"]);
              }
          }

          $totalProducts = 0;
          $countResult = mysqli_query($db, "SELECT COUNT(*) AS total FROM `products`");
          if ($countResult) {
              $countRow = mysqli_fetch_assoc($countResult);
              if ($countRow) {
                  $totalProducts = (int)$countRow["total"];
              }
          }

          if (count($brands) > 0) {
              $brandsText = implode(", ", $brands);
              echo "<p>На сьогодні наш каталог налічує <strong>" . $totalProducts . "</strong> моделей техніки. У нас представлена продукція таких відомих брендів, як " . $brandsText . ".</p>";
          } else {
              echo "<p>Наш каталог допомагає швидко підібрати побутову техніку для кухні, дому та догляду за собою за оптимальною ціною.</p>";
          }

          if (count($categories) > 0) {
              echo "<p><strong>Доступні категорії каталогу:</strong> ";
              $catLinks = [];

              foreach ($categories as $cat) {
                  $catId = (int)$cat["category_id"];
                  $catName = htmlspecialchars((string)$cat["category_name"]);

                  if ($isLoggedIn) {
                      $catLinks[] = "<a href='catalog.php?category=" . $catId . "'>" . $catName . "</a>";
                  } else {
                      $catLinks[] = $catName;
                  }
              }

              echo implode(", ", $catLinks) . ".</p>";
          }

          mysqli_close($db);
          ?>

          <h2>Чому обирають нас</h2>
          <ul>
            <li>Офіційна гарантія та сертифікована техніка від перевірених виробників.</li>
            <li>Зручний підбір товарів за категоріями та виробниками в онлайн-каталозі.</li>
            <li>Швидка доставка по всій Україні та можливість самовивозу з пункту видачі.</li>
            <li>Професійна консультація перед покупкою та підтримка клієнтів.</li>
          </ul>

          <h2>Контактна інформація</h2>
          <ul>
            <li><strong>Адреса:</strong> м. Суми, вул. Харківська, 12</li>
            <li><strong>Телефон:</strong> +38 (050) 123-45-67</li>
            <li><strong>Email:</strong> info@techstore.ua</li>
            <li><strong>Графік роботи:</strong> Пн–Пт: 09:00 – 19:00, Сб–Нд: 10:00 – 17:00</li>
          </ul>
        </div>
      </div>

      <div class="footer">© 2026 Грінченко Д.О.</div>
    </div>
  </body>
</html>