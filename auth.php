<?php
// Ініціалізація
session_start();
require_once "connect.php";
require_once "functions.php";

$message = "";

// Обробка POST
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = mb_strtolower(getPostString("email"), "UTF-8");
    $password = "";
    if (isset($_POST["password"])) {
        $password = (string)$_POST["password"];
    }

    // Валідація полів
    if ($email === "" || trim($password) === "") {
        $message = "Заповніть усі поля форми.";
    } else {
        // Пошук користувача
        $stmtCheck = executePrepared(
            $db,
            "SELECT `user_id`, `user_name`, `password`, `role` FROM `users` WHERE `email` = ?",
            "s",
            [$email]
        );

        if ($stmtCheck) {
            $result = mysqli_stmt_get_result($stmtCheck);
            $user = mysqli_fetch_assoc($result);
            mysqli_stmt_close($stmtCheck);

            // Перевірка пароля
            if ($user && password_verify($password, $user["password"])) {
                // Дані сесії
                session_regenerate_id(true);

                $_SESSION["user_id"] = (int)$user["user_id"];
                $_SESSION["user_name"] = $user["user_name"];
                $_SESSION["role"] = (int)$user["role"];

                mysqli_close($db);

                // Перенаправлення
                if ($_SESSION["role"] === 1) {
                    header("Location: admin.php");
                    exit;
                } else {
                    header("Location: main.php");
                    exit;
                }
            } else {
                $message = "Неправильний email або пароль.";
            }
        } else {
            $message = "Помилка запиту до бази даних.";
        }
    }
} else {
    $message = "Дані не передано. Спочатку заповніть форму авторизації.";
}

mysqli_close($db);
?>
<!DOCTYPE html>
<html lang="uk">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Результат авторизації</title>
    <link rel="stylesheet" href="css/style.css" />
  </head>

  <body>
    <div class="main">
      <!-- Вивід результату -->
      <div class="content">
        <h1 class="page-title">Результат обробки форми авторизації</h1>

        <div class="specs-box">
          <?php
            echo "<p>" . htmlspecialchars($message, ENT_QUOTES, "UTF-8") . "</p><br>";
            echo "<a href='authform.php' class='btn btn-dark'>Повернутися до авторизації</a>";
          ?>
        </div>
      </div>

      <!-- Футер -->
      <div class="footer">© 2026 Грінченко Д.О.</div>
    </div>
  </body>
</html>