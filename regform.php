<?php
// Старт сесії
session_start();

// Перевірка сесії
if (isset($_SESSION["user_id"])) {
    if (isset($_SESSION["role"]) && (int)$_SESSION["role"] === 1) {
        header("Location: admin.php");
        exit;
    } else {
        header("Location: main.php");
        exit;
    }
}

// Шапка
$pageTitle = "Реєстрація";
require_once "header.php";
?>

      <!-- Основний контент -->
      <div class="content">
        <h1 class="page-title">Створення облікового запису</h1>

        <!-- Форма реєстрації -->
        <div class="auth-wrap">
          <div class="auth-box">
            <h2>Реєстрація</h2>
            <form name="regForm" action="reg.php" method="POST" onsubmit="return validateRegister()" novalidate>
              <div class="form-group">
                <label for="regName">Ім'я:</label>
                <input type="text" id="regName" name="name" placeholder="Введіть ваше ім'я" />
                <p class="error" id="regNameError"></p>
              </div>

              <div class="form-group">
                <label for="regEmail">Email:</label>
                <input type="email" id="regEmail" name="email" placeholder="example@mail.com" />
                <p class="error" id="regEmailError"></p>
              </div>

              <div class="form-group">
                <label for="regPass">Пароль:</label>
                <input type="password" id="regPass" name="password" placeholder="Мінімум 6 символів" />
                <p class="error" id="regPassError"></p>
              </div>

              <div class="form-group">
                <label for="regPass2">Підтвердження пароля:</label>
                <input type="password" id="regPass2" name="password_confirm" placeholder="Повторіть пароль" />
                <p class="error" id="regPass2Error"></p>
              </div>

              <button type="submit" class="btn">Зареєструватися</button>
            </form>

            <p class="auth-switch">
              Вже маєте обліковий запис? <a href="authform.php">Увійти</a>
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

    <!-- Скрипти -->
    <script src="js/auth.js"></script>
  </body>
</html>