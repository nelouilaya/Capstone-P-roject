<?php
require_once "../../config/conn.php";
require_once "../../config/sweetAlert.php";
require_once "../../config/validators.php";
require_once "../../config/functions.php";
require_once "../../includes/global/logger.php";

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["addToWishlist"])) {

    $username = $_SESSION["username"];
    $productId = trim(base64_decode($_POST["productId"]));

    if (empty($username) || empty($productId)) {
        notification("error", "Invalid Product", "Invalid product! Please try again.");
        header("Location: " . $_SERVER["HTTP_REFERER"]);
        exit();
    } else {
        try {
            $conn->begin_transaction();

            $validateProduct = $conn->prepare("SELECT 
                                                    *
                                                FROM products_table 
                                                WHERE product_id = ? LIMIT 1");
            $validateProduct->bind_param("i", $productId);
            $validateProduct->execute();

            $queryResult = $validateProduct->get_result();

            if ($queryResult->num_rows === 1) {
                $validateProductFromWishlist = $conn->prepare("SELECT * FROM wishlist_table
                                                                WHERE added_by = ? AND product_id = ? LIMIT 1");
                $validateProductFromWishlist->bind_param("si", $username, $productId);
                $validateProductFromWishlist->execute();

                $wishlistQueryResult = $validateProductFromWishlist->get_result();

                if ($wishlistQueryResult->num_rows <= 0) {
                    $addToWishlist = $conn->prepare("INSERT INTO wishlist_table(added_by, product_id)
                                                        VALUES(?, ?)");
                    $addToWishlist->bind_param("si", $username, $productId);
                    $addToWishlist->execute();

                    addUserLog($username, "Add to Wishlist", "Added a product to wishlist.");
                    $conn->commit();

                    notification("success", "Product Added to Wishlist", "Product added to wishlist!");
                    header("Location: " . $_SERVER["HTTP_REFERER"]);
                    exit();
                } else {
                    $conn->rollback();
                    notification("error", "Add Failed", "Product already in wishlist! Please try again.");
                    header("Location: " . $_SERVER["HTTP_REFERER"]);
                    exit();
                }
            } else {
                $conn->rollback();
                notification("error", "Invalid Product", "Invalid product! Please try again.");
                header("Location: " . $_SERVER["HTTP_REFERER"]);
                exit();
            }
        } catch (mysqli_sql_exception $e) {
            $conn->rollback();
            notification("error", "Invalid Product", "Something went wrong! Please try again.");
            header("Location: " . $_SERVER["HTTP_REFERER"]);
            exit();
        }
    }
} else if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["removeFromWishlist"])) {

    $username = $_SESSION["username"];
    $wishlistId = trim(base64_decode($_POST["wishlistId"]));

    if (empty($wishlistId)) {
        notification("error", "Invalid Wishlist", "Invalid wishlist! Please try again.");
        header("Location: " . $_SERVER["HTTP_REFERER"]);
        exit();
    } else {
        try {
            $conn->begin_transaction();

            $validateProductFromWishlist = $conn->prepare("SELECT * FROM wishlist_table WHERE wishlist_id = ? LIMIT 1");
            $validateProductFromWishlist->bind_param("i", $wishlistId);
            $validateProductFromWishlist->execute();

            $wishlistQueryResult = $validateProductFromWishlist->get_result();

            if ($wishlistQueryResult->num_rows === 1) {
                $removeFromWishlist = $conn->prepare("DELETE FROM wishlist_table WHERE wishlist_id = ?");
                $removeFromWishlist->bind_param("i", $wishlistId);
                $removeFromWishlist->execute();

                addUserLog($username, "Removed from Wishlist", "Removed a product from wishlist.");
                $conn->commit();

                notification("success", "Product Removed to Wishlist", "Product removed to wishlist!");
                header("Location: " . $_SERVER["HTTP_REFERER"]);
                exit();
            } else {
                $conn->rollback();
                notification("error", "Remove Failed", "Product not found in wishlist! Please try again.");
                header("Location: " . $_SERVER["HTTP_REFERER"]);
                exit();
            }
        } catch (mysqli_sql_exception $e) {
            $conn->rollback();
            notification("error", "Invalid Wishlist", "Something went wrong! Please try again.");
            header("Location: " . $_SERVER["HTTP_REFERER"]);
            exit();
        }
    }
} else {
    header("Location: ../../index.php");
    exit();
}
