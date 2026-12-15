<?php
$pageTitle = "Головна";
require_once "header.php";
?>

      <div class="content">
        <div class="banner-box">
          <div class="banner-info">
            <h1>Каталог дрібної побутової техніки</h1>
            <p>
              Ознайомлення, підбір та детальні характеристики техніки для вашої оселі.
              <?php if (!$isLoggedIn): ?>
                Доступ до повного каталогу та цін відкритий лише зареєстрованим користувачам.
              <?php endif; ?>
            </p>
            <?php if ($isLoggedIn): ?>
              <a href="catalog.php" class="btn">Перейти до каталогу → </a>
            <?php else: ?>
              <a href="authform.php" class="btn">Увійти або зареєструватися → </a>
            <?php endif; ?>
          </div>

          <div class="banner-img">
            <img src="uploads/banner.jpeg" alt="Побутова техніка для кухні та дому" />
          </div>
        </div>

        <div class="about-info">
          <h2>Про нас</h2>
          <p class="about-subtitle">Інтернет-магазин побутової техніки</p>
          <p>Ми спеціалізуємося на продажі сучасної та надійної побутової техніки для кухні, прибирання оселі та щоденного комфорту. Уся продукція проходить перевірку якості та має офіційну гарантію від виробника.</p>
          <p>Наш каталог допомагає швидко підібрати побутову техніку для кухні, дому та догляду за собою за оптимальною ціною. Зручна навігація та фільтри дозволяють легко порівняти характеристики моделей і знайти оптимальне рішення для щоденних потреб.</p>
        </div>

        <h2 class="section-heading">Чому обирають нас</h2>
        <div class="features-grid">
          <div class="feature-card">
            <div class="feature-text">
              <h3>Офіційна гарантія</h3>
              <p>та сертифікована техніка від перевірених виробників.</p>
            </div>
          </div>

          <div class="feature-card">
            <div class="feature-text">
              <h3>Зручний підбір</h3>
              <p>товарів за категоріями та виробниками в онлайн-каталозі.</p>
            </div>
          </div>

          <div class="feature-card">
            <div class="feature-text">
              <h3>Повні характеристики</h3>
              <p>детальне порівняння моделей та зручна фільтрація.</p>
            </div>
          </div>

          <div class="feature-card">
            <div class="feature-text">
              <h3>Професійна консультація</h3>
              <p>допомога у виборі та детальна інформація про техніку.</p>
            </div>
          </div>
        </div>

        <div class="about-info">
          <h2>Контактна інформація</h2>
          <ul class="contacts-list">
            <li>Адреса: м. Суми, вул. Харківська, 12</li>
            <li>Телефон: +38 (050) 123-45-67</li>
            <li>Email: info@techstore.ua</li>
            <li>Графік роботи: Пн–Пт: 09:00 – 19:00, Сб–Нд: 10:00 – 17:00</li>
          </ul>
        </div>
      </div>

      <div class="footer">© 2026 Грінченко Д.О.</div>
    </div>

    <?php
    mysqli_close($db);
    ?>
  </body>
</html>