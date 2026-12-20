<?php
// Ініціалізація
require_once "functions.php";
requireAdmin();
require_once "connect.php";

$message = "";
$categoryId = 0;

// ID категорії
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (isset($_POST["id"])) {
        $categoryId = (int)$_POST["id"];
    }
} elseif (isset($_GET["id"])) {
    $categoryId = (int)$_GET["id"];
}

$submittedName = null;

// Обробка POST
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $categoryName = getPostString("categoryName");
    $submittedName = $categoryName;
    $nameLen = mb_strlen($categoryName, "UTF-8");

    // Валідація даних
    if ($categoryId <= 0) {
        $message = "Некоректний ідентифікатор категорії.";
    } elseif ($categoryName === "") {
        $message = "Введіть назву категорії.";
    } elseif ($nameLen < 2 || $nameLen > 60) {
        $message = "Назва категорії має містити від 2 до 60 символів.";
    } else {
        // Перевірка дублікату
        $stmtCheck = executePrepared(
            $db,
            "SELECT `category_id` FROM `categories` WHERE LOWER(`category_name`) = ? AND `category_id` <> ?",
            "si",
            [mb_strtolower($categoryName, "UTF-8"), $categoryId]
        );

        if ($stmtCheck) {
            $checkResult = mysqli_stmt_get_result($stmtCheck);
            $duplicateExists = false;
            if ($checkResult && mysqli_num_rows($checkResult) > 0) {
                $duplicateExists = true;
            }
            mysqli_stmt_close($stmtCheck);

            if ($duplicateExists) {
                $message = "Категорія з такою назвою вже існує.";
            } else {
                // Оновлення категорії
                $stmtUpdate = executePrepared(
                    $db,
                    "UPDATE `categories` SET `category_name` = ? WHERE `category_id` = ?",
                    "si",
                    [$categoryName, $categoryId]
                );

                if ($stmtUpdate) {
                    mysqli_stmt_close($stmtUpdate);
                    mysqli_close($db);
                    header("Location: admin.php#tab-categories");
                    exit;
                } else {
                    $message = "Помилка оновлення категорії в базі даних.";
                }
            }
        } else {
            $message = "Помилка перевірки категорії в базі даних.";
        }
    }
}

// Запит категорії
$category = null;
if ($categoryId > 0) {
    $stmtGet = executePrepared(
        $db,
        "SELECT `category_id`, `category_name` FROM `categories` WHERE `category_id` = ?",
        "i",
        [$categoryId]
    );

    if ($stmtGet) {
        $resultGet = mysqli_stmt_get_result($stmtGet);
        $category = mysqli_fetch_assoc($resultGet);
        mysqli_stmt_close($stmtGet);
    }
}

// Шапка сторінки
$pageTitle = "Редагування категорії";
$extraCss = "css/admin.css";
require_once "header.php";
?>

      <div class="content">
        <?php
        // Категорія відсутня
        if (!$category) {
            echo "<h1 class='page-title'>Категорію не знайдено</h1>
                  <div class='specs-box'>
                    <p>Запитувану категорію не знайдено або вона була видалена.</p><br />
                    <a href='admin.php#tab-categories' class='btn btn-dark'>Повернутися до адмін-панелі</a>
                  </div>";
        } else {
            // Підготовка даних
            $currentName = (string)$category["category_name"];
            if ($submittedName !== null) {
                $currentName = $submittedName;
            }
            $safeName = htmlspecialchars($currentName, ENT_QUOTES, "UTF-8");

            echo "<h1 class='page-title'>Редагування категорії #" . (int)$category["category_id"] . "</h1>";

            // Повідомлення помилки
            if ($message !== "") {
                echo "<div class='specs-box'>
                        <p class='error'>" . htmlspecialchars($message, ENT_QUOTES, "UTF-8") . "</p>
                      </div>";
            }

            // Форма редагування
            echo "<div class='admin-box'>
                    <h2>Зміна назви категорії</h2>
                    <form id='categoryForm' action='editCategory.php?id=" . (int)$category["category_id"] . "' method='POST'>
                      <input type='hidden' name='id' value='" . (int)$category["category_id"] . "' />
                      <div class='form-group'>
                        <label for='categoryName'>Назва категорії:</label>
                        <input type='text' id='categoryName' name='categoryName' maxlength='60' value='" . $safeName . "' />
                        <p id='categoryNameError' class='error'></p>
                      </div>
                      <button type='submit' class='btn'>Зберегти зміни</button>
                      <a href='admin.php#tab-categories' class='btn btn-dark'>Скасувати</a>
                    </form>
                  </div>";
        }

        // Закриття БД
        mysqli_close($db);
        ?>
      </div>

      <!-- Футер -->
      <div class="footer">© 2026 Грінченко Д.О.</div>
    </div>

    <script src="js/admin.js"></script>
  </body>
</html>