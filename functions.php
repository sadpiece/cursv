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

function formatPriceWithOld($price, $oldPrice)
{
    $html = formatPrice($price);
    if ($oldPrice !== null && (float)$oldPrice > (float)$price) {
        $html .= " <s class='old-price'>" . formatPrice($oldPrice) . "</s>";
    }
    return $html;
}