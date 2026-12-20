<?php
// Ініціалізація
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once "connect.php";

// Дані користувача
$isLoggedIn = false;
$userName = "";
$isAdmin = false;

if (isset($_SESSION["user_id"])) {
    $isLoggedIn = true;

    if (isset($_SESSION["user_name"])) {
        $userName = htmlspecialchars((string)$_SESSION["user_name"], ENT_QUOTES, "UTF-8");
    }

    if (isset($_SESSION["role"]) && (int)$_SESSION["role"] === 1) {
        $isAdmin = true;
    }
}

// Параметри сторінки
if (!isset($pageTitle) || trim((string)$pageTitle) === "") {
    $pageTitle = "Інтернет-магазин побутової техніки";
}

$extraCssHtml = "";
if (isset($extraCss) && trim((string)$extraCss) !== "") {
    $extraCssHtml = "\n    <link rel=\"stylesheet\" href=\"" . htmlspecialchars((string)$extraCss, ENT_QUOTES, "UTF-8") . "\" />";
}

// Категорії меню
$navCategories = [];
if ($isLoggedIn) {
    $headerCatSql = "SELECT `category_id`, `category_name` FROM `categories` ORDER BY `category_id` ASC";
    $headerCatResult = mysqli_query($db, $headerCatSql);
    if ($headerCatResult) {
        while ($hRow = mysqli_fetch_assoc($headerCatResult)) {
            $navCategories[] = $hRow;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="uk">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title><?php echo htmlspecialchars((string)$pageTitle, ENT_QUOTES, "UTF-8"); ?></title>
    <link rel="stylesheet" href="css/style.css" /><?php echo $extraCssHtml; ?>
  </head>

  <body>
    <div class="main">
      <!-- Навігація -->
      <ul id="nav">
        <!-- Логотип -->
        <li class="logo">
          <a href="index.php">
            <img src="uploads/logo.jpg" alt="Логотип" />
          </a>
        </li>
        <li><a href="index.php">Головна</a></li>
        <?php
        // Пункти меню
        if ($isLoggedIn) {
            echo "<li><a href='main.php'>Вітрина</a></li>
                  <li><a href='catalog.php'>Каталог товарів</a></li>";

            // Список категорій
            if (count($navCategories) > 0) {
                echo "<li>
                        <a href='catalog.php'>Категорії ▼</a>
                        <ul>";

                foreach ($navCategories as $nCat) {
                    $nCatId = (int)$nCat["category_id"];
                    $nCatName = htmlspecialchars((string)$nCat["category_name"], ENT_QUOTES, "UTF-8");
                    echo "<li><a href='catalog.php?category=" . $nCatId . "'>" . $nCatName . "</a></li>";
                }

                echo "  </ul>
                      </li>";
            }
        }

        // Адмін-панель
        if ($isAdmin) {
            echo "<li><a href='admin.php' class='admin-link'>Адмін-панель</a></li>";
        }

        // Авторизація
        if ($isLoggedIn) {
            echo "<li><span class='nav-user'>Вітаємо, " . $userName . "</span></li>
                  <li><a href='logout.php' class='logout-link'>Вихід</a></li>";
        } else {
            echo "<li><a href='authform.php' class='auth-link'>Вхід</a></li>
                  <li><a href='regform.php' class='reg-link'>Реєстрація</a></li>";
        }
        ?>
      </ul>