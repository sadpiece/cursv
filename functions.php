<?php

function getPostString($key)
{
    if (isset($_POST[$key])) {
        return trim((string)$_POST[$key]);
    }
    return "";
}

function getPostInt($key)
{
    if (isset($_POST[$key])) {
        return (int)$_POST[$key];
    }
    return 0;
}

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

function validateCategoryData($db, $categoryName, $excludeCategoryId = 0)
{
    $nameLen = mb_strlen($categoryName, "UTF-8");
    if ($nameLen < 2 || $nameLen > 60) {
        return "Назва категорії має містити від 2 до 60 символів.";
    }

    if ($excludeCategoryId > 0) {
        $stmtCheck = executePrepared(
            $db,
            "SELECT `category_id` FROM `categories` WHERE LOWER(`category_name`) = LOWER(?) AND `category_id` <> ?",
            "si",
            [$categoryName, $excludeCategoryId]
        );
    } else {
        $stmtCheck = executePrepared(
            $db,
            "SELECT `category_id` FROM `categories` WHERE LOWER(`category_name`) = LOWER(?)",
            "s",
            [$categoryName]
        );
    }

    if (!$stmtCheck) {
        return "Помилка перевірки категорії в базі даних.";
    }

    $checkResult = mysqli_stmt_get_result($stmtCheck);
    $isDuplicate = false;
    if ($checkResult && mysqli_num_rows($checkResult) > 0) {
        $isDuplicate = true;
    }
    mysqli_stmt_close($stmtCheck);

    if ($isDuplicate) {
        return "Категорія з такою назвою вже існує.";
    }

    return "";
}

function validateProductData($db, $productName, $productBrand, $productCategoryId, $productPrice, $productDesc)
{
    $nameLen = mb_strlen($productName, "UTF-8");
    if ($nameLen < 2 || $nameLen > 100) {
        return "Назва товару має містити від 2 до 100 символів.";
    }

    $brandLen = mb_strlen($productBrand, "UTF-8");
    if ($brandLen < 2 || $brandLen > 60) {
        return "Назва виробника має містити від 2 до 60 символів.";
    }

    if ($productCategoryId <= 0) {
        return "Оберіть категорію зі списку.";
    }

    $stmtCat = executePrepared(
        $db,
        "SELECT `category_id` FROM `categories` WHERE `category_id` = ?",
        "i",
        [$productCategoryId]
    );
    if (!$stmtCat) {
        return "Помилка перевірки категорії товару.";
    }

    $catResult = mysqli_stmt_get_result($stmtCat);
    $catExists = false;
    if ($catResult && mysqli_num_rows($catResult) > 0) {
        $catExists = true;
    }
    mysqli_stmt_close($stmtCat);

    if (!$catExists) {
        return "Обраної категорії не існує в базі даних.";
    }

    if ($productPrice <= 0 || $productPrice > 10000000) {
        return "Ціна має бути в межах від 0.01 до 10 000 000 грн.";
    }

    $descLen = mb_strlen($productDesc, "UTF-8");
    if ($descLen < 5 || $descLen > 2000) {
        return "Опис товару має містити від 5 до 2000 символів.";
    }

    return "";
}

function getProductFormData($db)
{
    $productName = getPostString("productName");
    $productBrand = getPostString("productBrand");
    $productCategoryId = getPostInt("productCategoryId");
    $rawProductPrice = getPostString("productPrice");
    $productDesc = getPostString("productDesc");

    if (is_numeric($rawProductPrice)) {
        $productPrice = (float)$rawProductPrice;
    } else {
        $productPrice = 0.0;
    }

    $errorMessage = "";
    $rawOldPrice = getPostString("productOldPrice");
    $oldPriceVal = null;
    if ($rawOldPrice !== "") {
        if (!is_numeric($rawOldPrice)) {
            $errorMessage = "Стара ціна має бути коректним числом.";
        } else {
            $oldPriceVal = (float)$rawOldPrice;
        }
    }

    $isSlider = 0;
    if (isset($_POST["isSlider"])) {
        $isSlider = 1;
    }

    $isPromo = 0;
    if (isset($_POST["isPromo"])) {
        $isPromo = 1;
    }

    $rawSliderDesc = getPostString("productSliderDesc");
    $sliderDescVal = null;
    if ($rawSliderDesc !== "") {
        $sliderDescVal = mb_substr($rawSliderDesc, 0, 160, "UTF-8");
    }

    if ($errorMessage === "") {
        $errorMessage = validateProductData(
            $db,
            $productName,
            $productBrand,
            $productCategoryId,
            $productPrice,
            $productDesc
        );
    }

    if ($errorMessage === "" && $oldPriceVal !== null) {
        if ($oldPriceVal <= $productPrice || $oldPriceVal > 10000000) {
            $errorMessage = "Стара ціна має бути більшою за поточну ціну (до 10 000 000 грн).";
        }
    }

    return [
        "error" => $errorMessage,
        "productName" => $productName,
        "productBrand" => $productBrand,
        "productCategoryId" => $productCategoryId,
        "productPrice" => $productPrice,
        "oldPrice" => $oldPriceVal,
        "isSlider" => $isSlider,
        "isPromo" => $isPromo,
        "sliderDesc" => $sliderDescVal,
        "productDesc" => $productDesc
    ];
}

function validateProductImage($inputName, $isRequired = true)
{
    if (!isset($_FILES[$inputName]) || $_FILES[$inputName]["error"] === UPLOAD_ERR_NO_FILE) {
        if ($isRequired) {
            return [
                "ok" => false,
                "hasFile" => false,
                "message" => "Файл зображення не передано."
            ];
        }
        return [
            "ok" => true,
            "hasFile" => false
        ];
    }

    $fileTmpName = $_FILES[$inputName]["tmp_name"];
    $errorCode = $_FILES[$inputName]["error"];

    if ($errorCode !== UPLOAD_ERR_OK || !is_uploaded_file($fileTmpName)) {
        return [
            "ok" => false,
            "hasFile" => false,
            "message" => "Помилка завантаження файлу зображення."
        ];
    }

    $limitBytes = 1024 * 1024 * 5;
    if (filesize($fileTmpName) > $limitBytes) {
        return [
            "ok" => false,
            "hasFile" => false,
            "message" => "Розмір зображення не повинен перевищувати 5 Мбайт."
        ];
    }

    $image = getimagesize($fileTmpName);
    if ($image === false) {
        return [
            "ok" => false,
            "hasFile" => false,
            "message" => "Можна завантажувати лише коректні зображення."
        ];
    }

    $allowedTypes = [IMAGETYPE_JPEG, IMAGETYPE_PNG, IMAGETYPE_GIF, IMAGETYPE_WEBP];
    if (!in_array($image[2], $allowedTypes, true)) {
        return [
            "ok" => false,
            "hasFile" => false,
            "message" => "Дозволені формати зображень: JPG, PNG, GIF, WEBP."
        ];
    }

    $extension = image_type_to_extension($image[2]);
    $format = str_replace("jpeg", "jpg", $extension);

    return [
        "ok" => true,
        "hasFile" => true,
        "tmpName" => $fileTmpName,
        "format" => $format
    ];
}

function saveProductImage($fileTmpName, $format, $productId)
{
    $uploadDir = __DIR__ . "/upload";
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    $fullFileName = "product" . (int)$productId . $format;
    $destination = $uploadDir . "/" . $fullFileName;

    if (!move_uploaded_file($fileTmpName, $destination)) {
        return false;
    }

    return "upload/" . $fullFileName;
}

function deleteProductImage($relativePath)
{
    if ($relativePath !== "" && strpos($relativePath, "upload/") === 0) {
        $fullPath = __DIR__ . "/" . $relativePath;
        if (file_exists($fullPath)) {
            unlink($fullPath);
        }
    }
}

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

function formatPrice($price)
{
    $formatted = number_format((float)$price, 2, ".", " ");
    $formatted = rtrim(rtrim($formatted, "0"), ".");
    return $formatted . " грн";
}

function getProductBadge($isPromo, $price, $oldPrice, $defaultText = "")
{
    if ((int)$isPromo === 1) {
        return "Хіт продажу";
    }
    if ($oldPrice !== null && (float)$oldPrice > (float)$price) {
        return "Акція";
    }
    return $defaultText;
}

function formatPriceWithOld($price, $oldPrice)
{
    $html = formatPrice($price);
    if ($oldPrice !== null && (float)$oldPrice > (float)$price) {
        $html .= " <s class='old-price'>" . formatPrice($oldPrice) . "</s>";
    }
    return $html;
}