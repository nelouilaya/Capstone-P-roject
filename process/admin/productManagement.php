<?php

    require_once "../../config/conn.php";
    require_once "../../config/sweetAlert.php";
    require_once "../../config/validators.php";
    require_once "../../config/functions.php";
    require_once "../../includes/global/logger.php";

    // Add Category
    if($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["submitCategoryDetails"])) {

        $username = $_SESSION["username"];
        $categoryName = sanitizeNames($_POST["categoryName"]);
        $categoryDescription = sanitizeNames($_POST["categoryDescription"]);

        if(empty($username) || empty($categoryName)) {
            notification("error", "Invalid Input", "Invalid input! Please try again.");
            header("Location: ../../admin/home.php?page=add-category");
            exit();
        }

        $fileName = $_FILES["categoryImage"]["name"];
        $fileTmpName = $_FILES["categoryImage"]["tmp_name"];
        $fileSize = $_FILES["categoryImage"]["size"];
        $isFileError = $_FILES["categoryImage"]["error"];

        $fileExtention = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

        if ($isFileError !== UPLOAD_ERR_NO_FILE) {
            if (!validateFileType($fileExtention) || $isFileError !== 0) {
                notification("error", "Invalid Upload", "File is too large! Please try again.");
                header("Location: ../../admin/home.php?page=add-category");
                exit();
            }

            // Greater than 10MB
            else if ($fileSize > 10000000) {
                notification("error", "Invalid Upload", "File is too large! Please try again.");
                header("Location: ../../admin/home.php?page=add-category");
                exit();
            }
        }

        $uniqueFileName = "category_img_" . uniqid() . "." . $fileExtention;

        try {
            $conn->begin_transaction();

            $validateCategory = $conn->prepare("SELECT * FROM categories_table WHERE category_name = ?");
            $validateCategory->bind_param("s", $categoryName);
            $validateCategory->execute();

            $queryResult = $validateCategory->get_result();

            if ($queryResult->num_rows > 0) {
                $conn->rollback();
                notification("error", "Adding Failed", "Category already exists! Please try again.");
                header("Location: ../../admin/home.php?page=add-category");
                exit();
            } else {
                $addNewCategory = $conn->prepare("INSERT INTO categories_table(feature_photo, category_name, category_description, created_by, last_updated_by)
                                                        VALUES(?, ?, ?, ?, ?)");
                $addNewCategory->bind_param("sssss", $uniqueFileName, $categoryName, $categoryDescription, $username, $username);
                $addNewCategory->execute();

                $uploadPath = "../../uploads/category-images/" . $uniqueFileName;
                move_uploaded_file($fileTmpName, $uploadPath);

                addUserLog($username, "Add Category", "Added a new category: $categoryName");
                $conn->commit();

                notification("success", "Category Added", "Category added successfully!");
                header("Location: ../../admin/home.php?page=categories");
                exit();
            }
        } 
        
        catch (mysqli_sql_exception $e) {
            $conn->rollback();
            notification("error", "Adding Failed", "Something went wrong! Please try again.");
            header("Location: ../../admin/home.php?page=add-category");
            exit();
        }
    }

    // Update Category
    else if($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["submitCategoryEditDetails"])) {
        
        $username = $_SESSION["username"];
        $categoryId = htmlspecialchars(base64_decode($_POST["categoryId"]));
        $categoryName = htmlspecialchars($_POST["categoryName"]);
        $categoryDescription = sanitizeNames($_POST["categoryDescription"]);

        $encodedId = base64_encode($categoryId);

        if(empty($username) || empty($categoryName)) {
            notification("error", "Invalid Input", "Invalid input! Please try again.");
            header("Location: ../../admin/home.php?page=edit-category&category-id=$encodedId");
            exit();
        }

        $fileName = $_FILES["categoryImage"]["name"];
        $fileTmpName = $_FILES["categoryImage"]["tmp_name"];
        $fileSize = $_FILES["categoryImage"]["size"];
        $isFileError = $_FILES["categoryImage"]["error"];

        $fileExtention = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

        try {
            $conn->begin_transaction();

            if ($isFileError !== UPLOAD_ERR_NO_FILE) {
                if (!validateFileType($fileExtention) || $isFileError !== 0) {
                    $conn->rollback();
                    notification("error", "Invalid Upload", "File is too large! Please try again.");
                    header("Location: ../../admin/home.php?page=edit-category&category-id=$encodedId");
                    exit();
                }

                // Greater than 10MB
                else if ($fileSize > 10000000) {
                    $conn->rollback();
                    notification("error", "Invalid Upload", "File is too large! Please try again.");
                    header("Location: ../../admin/home.php?page=edit-category&category-id=$encodedId");
                    exit();
                }

                $uniqueFileName = "category_img_" . uniqid() . "." . $fileExtention;

                $updateCategory = $conn->prepare("UPDATE categories_table
                                                SET feature_photo = ?,
                                                category_name = ?,
                                                category_description = ?
                                                WHERE category_id = ?    
                                                ");
                $updateCategory->bind_param("sssi", $uniqueFileName, $categoryName, $categoryDescription, $categoryId);

                $uploadPath = "../../uploads/category-images/" . $uniqueFileName;
                move_uploaded_file($fileTmpName, $uploadPath);
            }

            else {
                $updateCategory = $conn->prepare("UPDATE categories_table
                                                SET category_name = ?,
                                                category_description = ?
                                                WHERE category_id = ?    
                                                ");
                $updateCategory->bind_param("ssi", $categoryName, $categoryDescription, $categoryId);
            }

            $updateCategory->execute();

            addUserLog($username, "Update Category", "Updated category: $categoryName");

            $conn->commit();

            notification("success", "Category Updated", "Category updated successfully!");
            header("Location: ../../admin/home.php?page=edit-category&category-id=$encodedId");
            exit();

        }

        catch(mysqli_sql_exception $e) {
            $conn->rollback();
            notification("error", "Update Failed", "Something went wrong! Please try again.");
            header("Location: ../../admin/home.php?page=edit-category&category-id=$encodedId");
            exit();
        }
    }

    // Delete Category
    else if($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["deleteCategory"])) {
        
        $loggedInUser = $_SESSION["username"];
        $categoryName = sanitizeNames($_POST["categoryName"]);
        $categoryId = htmlspecialchars(base64_decode($_POST["categoryId"]));

        if(empty($loggedInUser) || empty($categoryName) || empty($categoryId)) {
            notification("error", "Invalid Input", "Invalid input! Please try again.");
            header("Location: ../../admin/home.php?page=categories");
            exit();
        }

        else {
            try {
                $conn->begin_transaction();

                $validateCategory = $conn->prepare("SELECT * FROM categories_table WHERE category_id = ? LIMIT 1");
                $validateCategory->bind_param("i", $categoryId);
                $validateCategory->execute();

                $validateCategoryResult = $validateCategory->get_result();

                if($validateCategoryResult->num_rows === 1) {

                    $deleteCategory = $conn->prepare("DELETE FROM categories_table WHERE category_id = ?");
                    $deleteCategory->bind_param("i", $categoryId);
                    $deleteCategory->execute();

                    addUserLog($loggedInUser, "Delete Product", "Deleted a category: " . $categoryName);

                    $conn->commit();

                    notification("success", "Category Deleted", "Category deleted successfully!");
                    header("Location: ../../admin/home.php?page=categories");
                    exit();
                }

                else {
                    $conn->rollback();

                    notification("error", "Invalid Category", "Invalid category! Please try again.");
                    header("Location: ../../admin/home.php?page=categories");
                    exit();
                }
            }

            catch(mysqli_sql_exception $e) {
                $conn->rollback();
                notification("error", "Error Occurred", "Something went wrong! Please try again.");
                header("Location: ../../admin/home.php?page=categories");
                exit();
            }
        }
    }

    // Add Product
    else if($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["submitProductDetails"])) {

        $username = $_SESSION["username"];
        $productCode = htmlspecialchars(($_POST["productCode"]));
        $productCategory = trim($_POST["productCategory"] ?? '');
        $productCategory = $productCategory === '' ? null : $productCategory;
        $productName = htmlspecialchars($_POST["productName"]);
        $productPrice = trim($_POST["productPrice"]);
        $productDescription = sanitizeNames($_POST["productDescription"]);

        if(empty($username) || empty($productCode) || empty($productName) || empty($productPrice)) {
            notification("error", "Invalid Input", "Invalid input! Please try again.");
            header("Location: ../../admin/home.php?page=add-product");
            exit();
        }

        $fileName = $_FILES["productImage"]["name"];
        $fileTmpName = $_FILES["productImage"]["tmp_name"];
        $fileSize = $_FILES["productImage"]["size"];
        $isFileError = $_FILES["productImage"]["error"];

        $fileExtention = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

        if ($isFileError !== UPLOAD_ERR_NO_FILE) {
            if (!validateFileType($fileExtention)) {
                notification("error", "Invalid Upload", "Invalid file type! Please try again.");
                header("Location: ../../admin/home.php?page=add-product");
                exit();
            }

            // Greater than 10MB
            else if ($fileSize > 10000000) {
                notification("error", "Invalid Upload", "File is too large! Please try again.");
                header("Location: ../../admin/home.php?page=add-product");
                exit();
            }
        }

        if (!validatePrice($productPrice)) {
            notification("error", "Invalid Price", "Invalid product price! Please try again.");
            header("Location: ../../admin/home.php?page=add-product");
            exit();
        } 
        
        else {
            
            $fileName = $_FILES["productImage"]["name"];
            $fileTmpName = $_FILES["productImage"]["tmp_name"];
            $fileSize = $_FILES["productImage"]["size"];
            $isFileError = $_FILES["productImage"]["error"];

            $fileExtention = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

            $uniqueFileName = null;

            if ($isFileError !== UPLOAD_ERR_NO_FILE) {

                $uniqueFileName = "product_img_" . uniqid() . "." . $fileExtention;

                if (!validateFileType($fileExtention)) {
                    notification("error", "Invalid Upload", "Invalid file type! Please try again.");
                    header("Location: ../../admin/home.php?page=add-product");
                    exit();
                }

                // Greater than 10MB
                else if ($fileSize > 10000000) {
                    notification("error", "Invalid Upload", "File is too large! Please try again.");
                    header("Location: ../../admin/home.php?page=add-product");
                    exit();
                }
            }

            if (!validatePrice($productPrice)) {
                notification("error", "Invalid Price", "Invalid product price! Please try again.");
                header("Location: ../../admin/home.php?page=add-product");
                exit();
            } 
            
            else {
            
                try {
                    $conn->begin_transaction();

                    $validateProduct = $conn->prepare("SELECT * FROM products_table WHERE product_code = ?");
                    $validateProduct->bind_param("s", $productCode);
                    $validateProduct->execute();

                    $queryResult = $validateProduct->get_result();

                    if ($queryResult->num_rows > 0) {
                        $conn->rollback();
                        notification("error", "Adding Failed", "Product already exists! Please try again.");
                        header("Location: ../../admin/home.php?page=add-product");
                        exit();
                    } 
                    
                    else {
                        $addNewProduct = $conn->prepare("INSERT INTO products_table(feature_photo, product_code, product_name, product_price, product_category, product_description, created_by, last_updated_by)
                                                            VALUES(?, ?, ?, ?, ?, ?, ?, ?)");
                        $addNewProduct->bind_param("ssssisss", $uniqueFileName, $productCode, $productName, $productPrice, $productCategory, $productDescription, $username, $username);
                        $addNewProduct->execute();
        
                        $uploadPath = "../../uploads/product-images/" . $uniqueFileName;
                        move_uploaded_file($fileTmpName, $uploadPath);

                        addUserLog($username, "Add Product", "Added a new product: $productName");

                        $conn->commit();

                        notification("success", "Product Added", "Product added successfully!");
                        header("Location: ../../admin/home.php?page=products-list");
                        exit();
                    }
                } 
                
                catch (mysqli_sql_exception $e) {
                    $conn->rollback();
                    notification("error", "Adding Failed", "Something went wrong! Please try again.");
                    header("Location: ../../admin/home.php?page=add-product");
                    exit();
                }
            }
        }
    }

    // Update Product
    else if($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["submitProductEditDetails"])) {
        
        $username = $_SESSION["username"];
        $productId = htmlspecialchars(base64_decode($_POST["productId"]));
        $productCode = htmlspecialchars(($_POST["productCode"]));
        $productCategory = trim($_POST["productCategory"] ?? '');
        $productCategory = $productCategory === '' ? null : $productCategory;
        $productName = htmlspecialchars($_POST["productName"]);
        $productPrice = trim($_POST["productPrice"]);
        $productDescription = sanitizeNames($_POST["productDescription"]);

        $encodedId = base64_encode($productId);

        if(empty($username) || empty($productCode) || empty($productName) || empty($productPrice)) {
            notification("error", "Invalid Input", "Invalid input! Please try again.");
            header("Location: ../../admin/home.php?page=edit-product&product-id=$encodedId");
            exit();
        }

        $fileName = $_FILES["productImage"]["name"];
        $fileTmpName = $_FILES["productImage"]["tmp_name"];
        $fileSize = $_FILES["productImage"]["size"];
        $isFileError = $_FILES["productImage"]["error"];

        $fileExtention = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

        if (!validatePrice($productPrice)) {
            notification("error", "Invalid Price", "Invalid product price! Please try again.");
            header("Location: ../../admin/home.php?page=edit-product&product-id=$encodedId");
            exit();
        } 

        else {
            try {
                $conn->begin_transaction();

                if ($isFileError !== UPLOAD_ERR_NO_FILE) {
                    if (!validateFileType($fileExtention)) {
                        $conn->rollback();
                        notification("error", "Invalid Upload", "File is too large! Please try again.");
                        header("Location: ../../admin/home.php?page=edit-product&product-id=$encodedId");
                        exit();
                    }

                    // Greater than 10MB
                    else if ($fileSize > 10000000) {
                        $conn->rollback();
                        notification("error", "Invalid Upload", "File is too large! Please try again.");
                        header("Location: ../../admin/home.php?page=edit-product&product-id=$encodedId");
                        exit();
                    }
                

                    $uniqueFileName = "product_img_" . uniqid() . "." . $fileExtention;

                    $updateProduct = $conn->prepare("UPDATE products_table
                                                    SET feature_photo = ?,
                                                    product_code = ?,
                                                    product_name = ?,
                                                    product_price = ?,
                                                    product_category = ?,
                                                    product_description = ?,
                                                    last_update = CURRENT_TIMESTAMP(),
                                                    last_updated_by = ?
                                                    WHERE product_id = ?
                                                    ");
                    
                    $updateProduct->bind_param("sssiissi", $uniqueFileName, $productCode, $productName, $productPrice, $productCategory, $productDescription, $username, $productId);
                    $uploadPath = "../../uploads/product-images/" . $uniqueFileName;

                    move_uploaded_file($fileTmpName, $uploadPath);
                }
                
                else {
                    $updateProduct = $conn->prepare("UPDATE products_table
                                                    SET product_code = ?,
                                                    product_name = ?,
                                                    product_price = ?,
                                                    product_category = ?,
                                                    product_description = ?,
                                                    last_update = CURRENT_TIMESTAMP(),
                                                    last_updated_by = ?
                                                    WHERE product_id = ?
                                                    ");
                    
                    $updateProduct->bind_param("ssiissi", $productCode, $productName, $productPrice, $productCategory, $productDescription, $username, $productId);
                }

                $updateProduct->execute();

                addUserLog($username, "Update Product", "Updated product: $productName");
                $conn->commit();

                notification("success", "Update Success", "Product updated successfully!");
                header("Location: ../../admin/home.php?page=edit-product&product-id=$encodedId");
                exit();
            }

            catch(mysqli_sql_exception $e) {
                $conn->rollback();
                notification("error", "Invalid Update", "Something went wrong! Please try again.");
                header("Location: ../../admin/home.php?page=edit-product&product-id=$encodedId");
                exit();
            }
        }


    }

    // Delete Product
    else if($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["deleteProduct"])) {
        
        $loggedInUser = $_SESSION["username"];
        $productName = sanitizeNames($_POST["productName"]);
        $productId = htmlspecialchars(base64_decode($_POST["productId"]));

        if(empty($loggedInUser) || empty($productName) || empty($productId)) {
            notification("error", "Invalid Input", "Invalid input! Please try again.");
            header("Location: ../../admin/home.php?page=products-list");
            exit();
        }

        else {
            try {
                $conn->begin_transaction();

                $validateProduct = $conn->prepare("SELECT * FROM products_table WHERE product_id = ? LIMIT 1");
                $validateProduct->bind_param("i", $productId);
                $validateProduct->execute();

                $validateProductResult = $validateProduct->get_result();

                if($validateProductResult->num_rows === 1) {

                    $deleteProduct = $conn->prepare("DELETE FROM products_table WHERE product_id = ?");
                    $deleteProduct->bind_param("i", $productId);
                    $deleteProduct->execute();

                    addUserLog($loggedInUser, "Delete Product", "Deleted a product: " . $productName);

                    $conn->commit();

                    notification("success", "Product Deleted", "Product deleted successfully!");
                    header("Location: ../../admin/home.php?page=products-list");
                    exit();
                }

                else {
                    $conn->rollback();

                    notification("error", "Invalid Product", "Invalid product! Please try again.");
                    header("Location: ../../admin/home.php?page=products-list");
                    exit();
                }
            }

            catch(mysqli_sql_exception $e) {
                $conn->rollback();
                notification("error", "Error Occurred", "Something went wrong! Please try again.");
                header("Location: ../../admin/home.php?page=products-list");
                exit();
            }
        }
    }

    // Add Ingredient
    else if($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["submitIngredientDetails"])) {

        $username = $_SESSION["username"];
        $ingredientName = sanitizeNames($_POST["ingredientName"]);
        $stockAmount = trim($_POST["stockAmount"]);
        $measurement = trim($_POST["unitOfMeasurement"]);
        $ingredientDescription = strip_tags($_POST["ingredientDescription"]);

        if(empty($username) || empty($ingredientName) || empty($stockAmount)) {
            notification("error", "Invalid Input", "Invalid input! Please try again.");
            header("Location: ../../admin/home.php?page=add-ingredients");
            exit();
        }

        $fileName = $_FILES["ingredientImage"]["name"];
        $fileTmpName = $_FILES["ingredientImage"]["tmp_name"];
        $fileSize = $_FILES["ingredientImage"]["size"];
        $isFileError = $_FILES["ingredientImage"]["error"];

        $fileExtention = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

        if ($isFileError !== UPLOAD_ERR_NO_FILE) {
            if (!validateFileType($fileExtention)) {
                notification("error", "Invalid Upload", "File is too large! Please try again.");
                header("Location: ../../admin/home.php?page=add-ingredients");
                exit();
            }

            // Greater than 10MB
            else if ($fileSize > 10000000) {
                notification("error", "Invalid Upload", "File is too large! Please try again.");
                header("Location: ../../admin/home.php?page=add-ingredients");
                exit();
            }
        }

        if (!validateAmount($stockAmount)) {
            notification("error", "Invalid Amount", "Invalid stock amount! Please try again.");
            header("Location: ../../admin/home.php?page=add-ingredients");
            exit();
        } 
        
        else {
            $uniqueFileName = "ingredient_img_" . uniqid() . "." . $fileExtention;

            try {
                $conn->begin_transaction();

                $validateIngredient = $conn->prepare("SELECT * FROM ingredients_table WHERE ingredient_name = ? AND unit = ?");
                $validateIngredient->bind_param("ss", $ingredientName, $measurement);
                $validateIngredient->execute();

                $queryResult = $validateIngredient->get_result();

                if ($queryResult->num_rows > 0) {
                    
                    $ingredientData = $queryResult->fetch_object();
                    $ingredientId = $ingredientData->ingredient_id;
                    $ingredientStock = $ingredientData->amount;

                    $newStockAmount = (int)$ingredientStock + (int)$stockAmount;

                    $updateStockAmount = $conn->prepare("UPDATE ingredients_table
                                                        SET amount = ?,
                                                        updated_at = CURRENT_TIMESTAMP(),
                                                        last_updated_by = ?
                                                        WHERE ingredient_id = ?");
                    $updateStockAmount->bind_param("isi", $newStockAmount, $username, $ingredientId);
                    $updateStockAmount->execute();

                    notification("info", "Ingredient Exists", message: "Ingredient already exists! Only updated stock amount.");
                    addUserLog($username, "Update Ingredient", "Updated an ingredient stock: $ingredientName");
                } 
                
                else {
                    $addNewIngredient = $conn->prepare("INSERT INTO ingredients_table(feature_photo, ingredient_name, amount, unit, ingredient_description, added_by, last_updated_by)
                                                        VALUES(?, ?, ?, ?, ?, ?, ?)");
                    $addNewIngredient->bind_param("ssissss", $uniqueFileName, $ingredientName, $stockAmount, $measurement, $ingredientDescription, $username, $username);
                    $addNewIngredient->execute();

                    $uploadPath = "../../uploads/ingredient-images/" . $uniqueFileName;
                    move_uploaded_file($fileTmpName, $uploadPath);

                    notification("success", "Ingredient Added", "Ingredient added successfully!");
                    addUserLog($username, "Add Ingredient", "Added a new ingredient: $ingredientName");
                }

                $conn->commit();

                header("Location: ../../admin/home.php?page=ingredients-list");
                exit();
            } 
            
            catch (mysqli_sql_exception $e) {
                $conn->rollback();
                notification("error", "Adding Failed", "Something went wrong! Please try again." . $e->getMessage());
                header("Location: ../../admin/home.php?page=add-ingredients");
                exit();
            }
        }
    }

    // Update Ingredient
    else if($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["submitEditIngredientDetails"])) {

        $username = $_SESSION["username"];
        $ingredientId = htmlspecialchars(base64_decode($_POST["ingredientId"]));
        $ingredientName = sanitizeNames($_POST["ingredientName"]);
        $stockAmount = trim($_POST["stockAmount"]);
        $ingredientDescription = strip_tags($_POST["ingredientDescription"]);

        $encodedId = base64_encode($ingredientId);

        if(empty($username) || empty($ingredientId) || empty($ingredientName) || empty($stockAmount)) {
            notification("error", "Invalid Input", "Invalid input! Please try again.");
            header("Location: ../../admin/home.php?page=edit-ingredient&ingredient-id=$encodedId");
            exit();
        }

        $fileName = $_FILES["ingredientImage"]["name"];
        $fileTmpName = $_FILES["ingredientImage"]["tmp_name"];
        $fileSize = $_FILES["ingredientImage"]["size"];
        $isFileError = $_FILES["ingredientImage"]["error"];

        $fileExtention = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

        if (!validateAmount($stockAmount)) {
            notification("error", "Invalid Amount", "Invalid stock amount! Please try again.");
            header("Location: ../../admin/home.php?page=edit-ingredient&ingredient-id=$encodedId");
            exit();
        } 

        else {

            try {
                $conn->begin_transaction();

                if ($isFileError !== UPLOAD_ERR_NO_FILE) {
                    if (!validateFileType($fileExtention)) {
                        notification("error", "Invalid Upload", "File is too large! Please try again.");
                        header("Location: ../../admin/home.php?page=edit-ingredient&ingredient-id=$encodedId");
                        exit();
                    }

                    // Greater than 10MB
                    else if ($fileSize > 10000000) {
                        notification("error", "Invalid Upload", "File is too large! Please try again.");
                        header("Location: ../../admin/home.php?page=edit-ingredient&ingredient-id=$encodedId");
                        exit();
                    }

                    $uniqueFileName = "ingredient_img_" . uniqid() . "." . $fileExtention;

                    $updateIngredient = $conn->prepare("UPDATE ingredients_table
                                                    SET feature_photo = ?,
                                                    ingredient_name = ?,
                                                    amount = ?,
                                                    ingredient_description = ?,
                                                    updated_at = CURRENT_TIMESTAMP(),
                                                    last_updated_by = ?
                                                    WHERE ingredient_id = ?
                                                    ");
                    $updateIngredient->bind_param("ssissi", $uniqueFileName, $ingredientName, $stockAmount, $ingredientDescription, $username, $ingredientId);
                
                    $uploadPath = "../../uploads/ingredient-images/" . $uniqueFileName;
                    move_uploaded_file($fileTmpName, $uploadPath);
                }

                else {
                    $updateIngredient = $conn->prepare("UPDATE ingredients_table
                                                    SET ingredient_name = ?,
                                                    amount = ?,
                                                    ingredient_description = ?,
                                                    updated_at = CURRENT_TIMESTAMP(),
                                                    last_updated_by = ?
                                                    WHERE ingredient_id = ?
                                                    ");
                    $updateIngredient->bind_param("sissi", $ingredientName, $stockAmount, $ingredientDescription, $username, $ingredientId);
                }

                $updateIngredient->execute();

                addUserLog($username, "Update Ingredient", "Updated an ingredient: " . $ingredientName);
                
                $conn->commit();

                notification("success", "Ingredient Updated", "Ingredient updated successfully!");
                header("Location: ../../admin/home.php?page=edit-ingredient&ingredient-id=$encodedId");
                exit();
            }

            catch(mysqli_sql_exception $e) {
                $conn->rollback();
                notification("error", "Invalid Update", "Something went wrong! Please try again.");
                header("Location: ../../admin/home.php?page=edit-ingredient&ingredient-id=$encodedId");
                exit();
            } 

        }
    }

    // Delete Ingredient
    else if($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["deleteIngredient"])) {
        
        $loggedInUser = $_SESSION["username"];
        $ingredientName = sanitizeNames($_POST["ingredientName"]);
        $ingredientId = htmlspecialchars(base64_decode($_POST["ingredientId"]));

        if(empty($loggedInUser) || empty($ingredientName) || empty($ingredientId)) {
            notification("error", "Invalid Input", "Invalid input! Please try again.");
            header("Location: ../../admin/home.php?page=ingredients-list");
            exit();
        }

        else {
            try {
                $conn->begin_transaction();

                $validateIngredient = $conn->prepare("SELECT * FROM ingredients_table WHERE ingredient_id = ? LIMIT 1");
                $validateIngredient->bind_param("i", $ingredientId);
                $validateIngredient->execute();

                $validateIngredientResult = $validateIngredient->get_result();

                if($validateIngredientResult->num_rows === 1) {

                    $deleteIngredient = $conn->prepare("DELETE FROM ingredients_table WHERE ingredient_id = ?");
                    $deleteIngredient->bind_param("i", $ingredientId);
                    $deleteIngredient->execute();

                    addUserLog($loggedInUser, "Delete Ingredient", "Deleted an ingredient: " . $ingredientName);

                    $conn->commit();

                    notification("success", "Ingredient Deleted", "Ingredient deleted successfully!");
                    header("Location: ../../admin/home.php?page=categories");
                    exit();
                }

                else {
                    $conn->rollback();

                    notification("error", "Invalid Category", "Invalid category! Please try again.");
                    header("Location: ../../admin/home.php?page=ingredients-list");
                    exit();
                }
            }

            catch(mysqli_sql_exception $e) {
                $conn->rollback();
                notification("error", "Error Occurred", "Something went wrong! Please try again.");
                header("Location: ../../admin/home.php?page=ingredients-list");
                exit();
            }
        }
    }

    
    else {
        header("Location: ../../index.php");
        exit();
    }

?>
