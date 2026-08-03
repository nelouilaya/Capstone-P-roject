<?php
    require_once "../../config/conn.php";
    require_once "../../config/sweetAlert.php";
    require_once "../../config/validators.php";
    require_once "../../config/functions.php";
    require_once "../../includes/global/logger.php";

    if($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["addProductIngredient"])) {

        $loggedInUser = $_SESSION["username"];
        $productName = sanitizeNames($_POST["productName"]);
        $productId = htmlspecialchars($_POST["productId"]);
        $ingredientId = htmlspecialchars($_POST["ingredientId"]);
        $ingredientQuantity = $_POST["ingredientQuantity"];

        if(empty($loggedInUser) || empty($productName) || empty($productId) || empty($ingredientId) || empty($ingredientQuantity)) {
            notification("error", "Invalid Input", "Invalid input! Please try again.");
            header("Location: " . $_SERVER["HTTP_REFERER"]);
            exit();
        }

        else if(!validateAmount($ingredientQuantity)) {
            notification("error", "Invalid Amount", "Invalid amount! Please try again.");
            header("Location: " . $_SERVER["HTTP_REFERER"]);
            exit();
        }

        else {
            try {
                $conn->begin_transaction();
                
                $validateProduct = $conn->prepare("SELECT * FROM products_table WHERE product_id = ? LIMIT 1");
                $validateProduct->bind_param("i", $productId);
                $validateProduct->execute();

                $productsQueryResult = $validateProduct->get_result();

                $validateIngredient = $conn->prepare("SELECT * FROM ingredients_table WHERE ingredient_id = ? LIMIT 1");
                $validateIngredient->bind_param("i", $ingredientId);
                $validateIngredient->execute();

                $ingredientsQueryResult = $validateIngredient->get_result();

                if($productsQueryResult->num_rows <= 0) {
                    $conn->rollback();
                    notification("error", "Invalid Product", "Invalid product! Please try again.");
                    header("Location: " . $_SERVER["HTTP_REFERER"]);
                    exit();
                }

                else if($ingredientsQueryResult->num_rows <= 0) {
                    $conn->rollback();
                    notification("error", "Invalid Ingredient", "Invalid ingredient! Please try again.");
                    header("Location: " . $_SERVER["HTTP_REFERER"]);
                    exit();
                }

                else {
                    $validateProductIngredient = $conn->prepare("SELECT * FROM product_ingredients_table WHERE product_id = ? AND ingredient_id = ? LIMIT 1");
                    $validateProductIngredient->bind_param("ii", $productId, $ingredientId);
                    $validateProductIngredient->execute();

                    $validateQueryResult = $validateProductIngredient->get_result();

                    if($validateQueryResult->num_rows === 1) {
                        $updateIngredientQuantity = $conn->prepare("UPDATE product_ingredients_table
                                                                    SET quantity = ?
                                                                    WHERE product_id = ? AND ingredient_id = ?");
                        $updateIngredientQuantity->bind_param("dii", $ingredientQuantity, $productId, $ingredientId);
                        $updateIngredientQuantity->execute();
                    }

                    else {
                        $insertIngredient = $conn->prepare("INSERT INTO product_ingredients_table(product_id, ingredient_id, quantity)
                                                        VALUES(?, ?, ?)");
                        $insertIngredient->bind_param("iid", $productId, $ingredientId, $ingredientQuantity);
                        $insertIngredient->execute();
                    }

                    addUserLog($loggedInUser, "Update Product", "Updated product: " . $productName);

                    $conn->commit();

                    notification("success", "Ingredient Added", "Ingredient added successfully!");
                    header("Location: " . $_SERVER["HTTP_REFERER"]);
                    exit();
                }
            }

            catch(mysqli_sql_exception $e) {
                $conn->rollback();

                notification("error", "Error Occurred", "Something went wrong! Please try again.");
                header("Location: " . $_SERVER["HTTP_REFERER"]);
                exit();
            }
        }
    }

    else if($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["updateProductIngredient"])) {

        $loggedInUser = $_SESSION["username"];
        $productName = sanitizeNames($_POST["productName"]);
        $productId = htmlspecialchars($_POST["productId"]);
        $ingredientItemId = htmlspecialchars($_POST["ingredientItemId"]);
        $ingredientId = htmlspecialchars($_POST["ingredientId"]);
        $ingredientQuantity = htmlspecialchars($_POST["ingredientQuantity"]);

        if(empty($loggedInUser) || empty($productName) || empty($productId) || empty($ingredientItemId) || empty($ingredientQuantity)) {
            notification("error", "Invalid Input", "Invalid input! Please try again.");
            header("Location: " . $_SERVER["HTTP_REFERER"]);
            exit();
        }

        else if(!validateAmount($ingredientQuantity)) {
            notification("error", "Invalid Amount", "Invalid amount! Please try again.");
            header("Location: " . $_SERVER["HTTP_REFERER"]);
            exit();
        }

        else {
            try {
                $conn->begin_transaction();

                $validateIngredient = $conn->prepare("SELECT * FROM product_ingredients_table WHERE ingredient_item_id = ? AND product_id = ? AND ingredient_id = ? LIMIT 1");
                $validateIngredient->bind_param("iii", $ingredientItemId, $productId, $ingredientId);
                $validateIngredient->execute();

                $ingredientsQueryResult = $validateIngredient->get_result();

                if($ingredientsQueryResult->num_rows <= 0) {
                    $conn->rollback();
                    notification("error", "Invalid Ingredient", "Invalid ingredient! Please try again.");
                    header("Location: " . $_SERVER["HTTP_REFERER"]);
                    exit();
                }

                else {
          
                    $updateIngredientQuantity = $conn->prepare("UPDATE product_ingredients_table
                                                                SET quantity = ?
                                                                WHERE ingredient_item_id =? AND product_id = ? AND ingredient_id = ?");
                    $updateIngredientQuantity->bind_param("diii", $ingredientQuantity, $ingredientItemId, $productId, $ingredientId);
                    $updateIngredientQuantity->execute();

                    addUserLog($loggedInUser, "Update Product", "Updated product: " . $productName);

                    $conn->commit();

                    notification("success", "Ingredient Updated", "Ingredient updated successfully!");
                    header("Location: " . $_SERVER["HTTP_REFERER"]);
                    exit();
                }
            }

            catch(mysqli_sql_exception $e) {
                $conn->rollback();

                notification("error", "Error Occurred", "Something went wrong! Please try again.");
                header("Location: " . $_SERVER["HTTP_REFERER"]);
                exit();
            }
        }
    }

    else if($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["removeProductIngredient"])) {

        $loggedInUser = $_SESSION["username"];
        $productName = sanitizeNames($_POST["productName"]);
        $ingredientItemId = htmlspecialchars($_POST["ingredientItemId"]);
        $productId = htmlspecialchars($_POST["productId"]);

        if(empty($loggedInUser) || empty($productName) || empty($ingredientItemId) || empty($productId)) {
            notification("error", "Invalid Input", "Invalid input! Please try again.");
            header("Location: " . $_SERVER["HTTP_REFERER"]);
            exit();
        }

        else {
            try {
                $conn->commit();

                $validateProductIngredient = $conn->prepare("SELECT * FROM product_ingredients_table WHERE ingredient_item_id = ? AND product_id = ? LIMIT 1");
                $validateProductIngredient->bind_param("ii", $ingredientItemId, $productId);
                $validateProductIngredient->execute();

                $productIngredientResult = $validateProductIngredient->get_result();

                if($productIngredientResult->num_rows === 1) {
                    $removeIngredient = $conn->prepare("DELETE FROM product_ingredients_table WHERE ingredient_item_id = ? AND product_id = ?");
                    $removeIngredient->bind_param("ii", $ingredientItemId, $productId);
                    $removeIngredient->execute();

                    addUserLog($loggedInUser, "Update Product", "Updated product: " . $productName);

                    $conn->commit();

                    notification("success", "Ingredient Removed", "Ingredient removed successfully!");
                    header("Location: " . $_SERVER["HTTP_REFERER"]);
                    exit();
                }

                else {
                    $conn->rollback();
                    notification("error", "Invalid Ingredient", "Invalid ingredient! Please try again.");
                    header("Location: " . $_SERVER["HTTP_REFERER"]);
                    exit();
                }
            }

            catch(mysqli_sql_exception $e) {
                $conn->rollback();
                notification("error", "Error Occurred", "Something went wrong! Please try again.");
                header("Location: " . $_SERVER["HTTP_REFERER"]);
                exit();
            }
        }
    }

    else {
        header("Location: ../../index.php");
        exit();
    }
?>