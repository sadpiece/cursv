<?php
// Підключення файлів
require_once "functions.php";
require_once "connect.php";

$message = "";
$isSuccess = false;

// Обробка форми
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Дані форми
    $userName = getPostString("name");
    $email = mb_strtolower(getPostString("email"), "UTF-8");

    $password = "";
    if (isset($_POST["password"])) {
        $password = (string)$_POST["password"];
    }

    $passwordConfirm = "";
    if (isset($_POST["password_confirm"])) {
        $passwordConfirm = (string)$_POST["password_confirm"];
    }

    $role = 0;
    $nameLen = mb_strlen($userName, "UTF-8");
    $passLen = mb_strlen($password, "UTF-8");

    // Валідація
    if ($userName === "" || $email === "" || trim($password) === "") {
        $message = "Заповніть усі обов'язкові поля форми.";
    } elseif ($nameLen < 2 || $nameLen > 50 || !preg_match("/^[a-zA-Zа-яА-ЯіІїЇєЄґҐ'\s-]+$/u", $userName)) {
        $message = "Ім'я має містити від 2 до 50 літер.";
    } elseif (mb_strlen($email, "UTF-8") > 100 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Введіть коректну email-адресу.";
    } elseif ($passLen < 6 || $passLen > 100) {
        $message = "Пароль має містити від 6 до 100 символів.";
    } elseif ($password !== $passwordConfirm) {
        $message = "Введені паролі не співпадають.";
    } else {
        // Перевірка email
        $stmtCheck = executePrepared(
            $db,
            "SELECT `user_id` FROM `users` WHERE `email` = ?",
            "s",
            [$email]
        );

        if ($stmtCheck) {
            $checkResult = mysqli_stmt_get_result($stmtCheck);
            $userExists = false;
            if ($checkResult && mysqli_num_rows($checkResult) > 0) {
                $userExists = true;
            }
            mysqli_stmt_close($stmtCheck);

            if ($userExists) {
                $message = "Користувач із таким E-mail вже зареєстрований.";
            } else {
                // Додавання користувача
                $passwordHash = password_hash($password, PASSWORD_BCRYPT);

                $stmtInsert = executePrepared(
                    $db,
                    "INSERT INTO `users` (`user_name`, `email`, `password`, `role`) VALUES (?, ?, ?, ?)",
                    "sssi",
                    [$userName, $email, $passwordHash, $role]
                );

                if ($stmtInsert) {
                    mysqli_stmt_close($stmtInsert);
                    $message = "Реєстрація пройшла успішно! Тепер ви можете увійти в обліковий запис.";
                    $isSuccess = true;
                } else {
                    $message = "Помилка збереження користувача в базу даних.";
                }
            }
        } else {
            $message = "Помилка перевірки даних у базі.";
        }
    }
} else {
    $message = "Дані не передано. Спочатку заповніть форму реєстрації.";
}

// Закриття БД
mysqli_close($db);
?>
<!DOCTYPE html>
<html lang="uk">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Результат реєстрації</title>
    <link rel="stylesheet" href="css/style.css" />
  </head>

  <body>
    <div class="main">
      <!-- Основний контент -->
      <div class="content">
        <h1 class="page-title">Результат обробки форми реєстрації</h1>

        <!-- Повідомлення -->
        <div class="specs-box">
          <p><?php echo htmlspecialchars($message); ?></p><br />
          <?php
          if ($isSuccess) {
              echo "<a href='authform.php' class='btn'>Перейти до входу</a>";
          } else {
              echo "<a href='regform.php' class='btn btn-dark'>Повернутися до реєстрації</a>";
          }
          ?>
        </div>
      </div>

      <!-- Футер -->
      <div class="footer">© 2026 Грінченко Д.О.</div>
    </div>
  </body>
</html>