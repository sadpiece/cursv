<?php

// Рядок POST
function getPostString($key)
{
    if (isset($_POST[$key])) {
        return trim((string)$_POST[$key]);
    }
    return "";
}

// Ціле POST
function getPostInt($key)
{
    if (isset($_POST[$key])) {
        return (int)$_POST[$key];
    }
    return 0;
}

// Підготовлений запит
function executePrepared($db, $sql, $types = "", $params = [])
{
    try {
        $stmt = mysqli_prepare($db, $sql);
        if (!$stmt) {
            return false;
        }

        if ($types !== "" && count($params) > 0) {
            mysqli_stmt_bind_param($stmt, $types, ...$params);
        }

        if (!mysqli_stmt_execute($stmt)) {
            mysqli_stmt_close($stmt);
            return false;
        }

        return $stmt;
    } catch (mysqli_sql_exception $e) {
        return false;
    }
}

// Дані форми
function getProductFormData()
{
    $productName = getPostString("productName");
    $brand = getPostString("productBrand");
    $categoryId = getPostInt("productCategoryId");

    $rawPrice = getPostString("productPrice");
    if (is_numeric($rawPrice)) {
        $price = (float)$rawPrice;
    } else {
        $price = 0.0;
    }

    $rawOldPrice = getPostString("productOldPrice");
    $oldPrice = null;
    if ($rawOldPrice !== "") {
        if (is_numeric($rawOldPrice)) {
            $oldPrice = (float)$rawOldPrice;
        } else {
            $oldPrice = 0.0;
        }
    }

    $rawSliderDesc = getPostString("productSliderDesc");
    $sliderDesc = null;
    if ($rawSliderDesc !== "") {
        $sliderDesc = $rawSliderDesc;
    }

    $isSlider = 0;
    if (isset($_POST["isSlider"])) {
        $isSlider = 1;
    }

    $isPromo = 0;
    if (isset($_POST["isPromo"])) {
        $isPromo = 1;
    }

    $description = str_replace("\r\n", "\n", getPostString("productDesc"));

    return [
        "product_name" => $productName,
        "brand" => $brand,
        "category_id" => $categoryId,
        "price" => $price,
        "old_price" => $oldPrice,
        "slider_desc" => $sliderDesc,
        "is_slider" => $isSlider,
        "is_promo" => $isPromo,
        "description" => $description
    ];
}

// Валідація фото
function validateProductImage($file, $isRequired = true)
{
    // Наявність файлу
    if (!is_array($file) || !isset($file["error"]) || $file["error"] === UPLOAD_ERR_NO_FILE) {
        if ($isRequired) {
            return [
                "success" => false,
                "has_file" => false,
                "tmp_name" => "",
                "extension" => "",
                "error" => "Оберіть фото товару."
            ];
        }

        return [
            "success" => true,
            "has_file" => false,
            "tmp_name" => "",
            "extension" => "",
            "error" => ""
        ];
    }

    $tmpPath = "";
    if (isset($file["tmp_name"])) {
        $tmpPath = (string)$file["tmp_name"];
    }

    $errorCode = (int)$file["error"];

    // Помилки завантаження
    if ($errorCode !== UPLOAD_ERR_OK || $tmpPath === "" || !is_uploaded_file($tmpPath)) {
        $errorMessages = [
            UPLOAD_ERR_INI_SIZE => "Розмір файлу перевищив значення upload_max_filesize в конфігурації PHP.",
            UPLOAD_ERR_FORM_SIZE => "Розмір завантажуваного файлу перевищив значення MAX_FILE_SIZE в HTML-формі.",
            UPLOAD_ERR_PARTIAL => "Завантажуваний файл був одержаний тільки частково.",
            UPLOAD_ERR_NO_FILE => "Файл не був завантажений.",
            UPLOAD_ERR_NO_TMP_DIR => "Відсутня тимчасова папка.",
            UPLOAD_ERR_CANT_WRITE => "Не вдалося записати файл на диск.",
            UPLOAD_ERR_EXTENSION => "PHP-розширення зупинило завантаження файлу."
        ];

        $outputMessage = "Помилка завантаження файлу зображення.";
        if (isset($errorMessages[$errorCode])) {
            $outputMessage = $errorMessages[$errorCode];
        }

        return [
            "success" => false,
            "has_file" => false,
            "tmp_name" => "",
            "extension" => "",
            "error" => $outputMessage
        ];
    }

    // Розмір файлу
    $maxBytes = 5 * 1024 * 1024;
    $fileSize = 0;
    if (isset($file["size"])) {
        $fileSize = (int)$file["size"];
    }

    if ($fileSize <= 0 || $fileSize > $maxBytes) {
        return [
            "success" => false,
            "has_file" => false,
            "tmp_name" => "",
            "extension" => "",
            "error" => "Розмір зображення не повинен перевищувати 5 Мбайт."
        ];
    }

    // Перевірка типу
    $allowedMimeTypes = [
        "image/jpeg" => "jpg",
        "image/png" => "png",
        "image/webp" => "webp",
        "image/gif" => "gif"
    ];

    $detectedMime = "";
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    if ($finfo) {
        $mimeResult = finfo_file($finfo, $tmpPath);
        if (is_string($mimeResult)) {
            $detectedMime = $mimeResult;
        }
        finfo_close($finfo);
    }

    if (!isset($allowedMimeTypes[$detectedMime])) {
        return [
            "success" => false,
            "has_file" => false,
            "tmp_name" => "",
            "extension" => "",
            "error" => "Дозволено завантажувати лише зображення формату JPG, PNG, WEBP або GIF."
        ];
    }

    // Перевірка зображення
    $imageInfo = getimagesize($tmpPath);
    if ($imageInfo === false) {
        return [
            "success" => false,
            "has_file" => false,
            "tmp_name" => "",
            "extension" => "",
            "error" => "Не вдалося обробити зображення."
        ];
    }

    $extension = $allowedMimeTypes[$detectedMime];

    return [
        "success" => true,
        "has_file" => true,
        "tmp_name" => $tmpPath,
        "extension" => $extension,
        "error" => ""
    ];
}

// Збереження фото
function saveProductImage($tmpPath, $extension, $productId)
{
    $uploadDir = "uploads";
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    $fileName = "product" . (int)$productId . "." . $extension;
    $targetPath = $uploadDir . "/" . $fileName;

    if (!move_uploaded_file($tmpPath, $targetPath)) {
        return false;
    }

    return $targetPath;
}

// Видалення фото
function deleteProductImage($imagePath)
{
    $path = trim((string)$imagePath);
    if ($path !== "" && strpos($path, "uploads/") === 0 && strpos($path, "..") === false && is_file($path)) {
        return unlink($path);
    }
    return false;
}

// Перевірка адміна
function requireAdmin()
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    if (!isset($_SESSION["user_id"]) || !isset($_SESSION["role"])) {
        header("Location: authform.php");
        exit;
    } elseif ((int)$_SESSION["role"] !== 1) {
        header("Location: main.php");
        exit;
    }
}

// Перевірка входу
function requireLogin()
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    if (!isset($_SESSION["user_id"])) {
        header("Location: authform.php");
        exit;
    }
}

// Формат ціни
function formatPrice($price)
{
    $formatted = number_format((float)$price, 2, ".", " ");
    $formatted = rtrim(rtrim($formatted, "0"), ".");
    return $formatted . " грн";
}

// Бейдж товару
function getProductBadge($isPromo, $price, $oldPrice)
{
    if ((int)$isPromo === 1) {
        return "Хіт продажу";
    }
    if ($oldPrice !== null && (float)$oldPrice > (float)$price) {
        return "Акція";
    }
    return "";
}

// Повна ціна
function formatPriceWithOld($price, $oldPrice)
{
    $html = formatPrice($price);
    if ($oldPrice !== null && (float)$oldPrice > (float)$price) {
        $html .= " <s class='old-price'>" . formatPrice($oldPrice) . "</s>";
    }
    return $html;
}