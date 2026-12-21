<?php
// Перевірка сесії
session_start();

if (isset($_SESSION["user_id"])) {
    if (isset($_SESSION["role"]) && (int)$_SESSION["role"] === 1) {
        header("Location: admin.php");
        exit;
    } else {
        header("Location: main.php");
        exit;
    }
}

// Шапка сторінки
$pageTitle = "Вхід";
require_once "header.php";
?>

      <!-- Основний контент -->
      <div class="content">
        <h1 class="page-title">Вхід до облікового запису</h1>

        <div class="auth-wrap">
          <!-- Форма входу -->
          <div class="auth-box">
            <h2>Авторизація</h2>
            <form name="loginForm" action="auth.php" method="POST" onsubmit="return validateLogin()" novalidate>
              <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" placeholder="example@mail.com" />
                <p class="error" id="loginEmailError"></p>
              </div>

              <div class="form-group">
                <label for="password">Пароль:</label>
                <input type="password" id="password" name="password" placeholder="Введіть пароль" />
                <p class="error" id="loginPassError"></p>
              </div>

              <button type="submit" class="btn">Увійти</button>
            </form>

            <p class="auth-switch">
              Ще немає облікового запису? <a href="regform.php">Зареєструватися</a>
            </p>
          </div>
        </div>
      </div>

      <!-- Футер -->
      <div class="footer">© 2026 Грінченко Д.О.</div>
    </div>

    <?php
      // Закриття БД
      mysqli_close($db);
    ?>

    <script src="js/auth.js"></script>
  </body>
</html>