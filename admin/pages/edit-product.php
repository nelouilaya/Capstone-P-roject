<?php
checkAccess($userType);
$productId = htmlspecialchars(base64_decode($_GET["product-id"]));

try {
    $validateProduct = $conn->prepare("SELECT * FROM products_table WHERE product_id = ? LIMIT 1");
    $validateProduct->bind_param("i", $productId);
    $validateProduct->execute();

    $validateProductResult = $validateProduct->get_result();

    if ($validateProductResult->num_rows === 1) {
        $productData = $validateProductResult->fetch_object();

        $productCode = $productData->product_code;
        $productName = $productData->product_name;
        $productCategory = $productData->product_category;
        $productPrice = $productData->product_price;
        $productDescription = $productData->product_description;
        $productImage = $productData->feature_photo;

        if (empty($productImage) || $productImage === null || !file_exists($productPictureFolderPath . $productImage)) {
            $productImage = "default-product-image.png";
        }
    } else {
        notification("error", "Invalid Product", "Invalid product! Please try again.");
        header("Location: home.php?page=products-list");
        exit();
    }
} catch (mysqli_sql_exception $e) {
    notification("error", "Invalid Product", "Something went wrong! Please try again.");
    header("Location: home.php?page=products-list");
    exit();
}
?>

<main class="main" id="main">

    <div class="pagetitle">

        <h1> <?php echo htmlspecialchars($pageTitles[$pageName]); ?> </h1>
        <nav>

            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="home.php?page=dashboard"> Home </a></li>
                <li class="breadcrumb-item"><a href="home.php?page=products-list"> Products List </a></li>
                <li class="breadcrumb-item active"> <?php echo htmlspecialchars($pageTitles[$pageName] . ": " . $productName); ?> </li>
            </ol>

        </nav>

    </div>

    <section class="section">

        <div class="row">

            <div class="col-lg-12">

                <div class="card shadow-sm border-0">
                    <div class="card-body p-4">

                        <div class="d-flex align-items-center mb-3">
                            <div class="bg-warning rounded-circle me-3 d-flex align-items-center justify-content-center shadow-sm" style="width: 40px; height: 40px;">
                                <i class="bi bi-pencil-square text-white fs-5"></i>
                            </div>

                            <div>
                                <h4 class="fw-bold mb-0"> Update Product: <?php echo htmlspecialchars($productName); ?></h4>
                            </div>

                        </div>

                        <p class="text-muted small">Fill in the changes you want to your product. </p>

                        <hr class="text-secondary opacity-25">

                        <form class="row g-4" action="../process/admin/productManagement.php" method="POST" enctype="multipart/form-data" autocomplete="off">

                            <input type="hidden" name="productId" value="<?php echo htmlspecialchars(base64_encode($productId)); ?>">
                            <div class="col-md-4 border-end">
                                <div class="p-3">
                                    <label class="form-label fw-bold d-block mb-3"> Product Image: </label>

                                    <div class="position-relative mb-3 group">

                                        <div class="d-flex align-items-center justify-content-center bg-light border border-2 border-dashed rounded-3" style="width: 100%; height: 300px; overflow: hidden; transition: all 0.3s ease;" id="drop-zone">

                                            <img id="imagePreview"
                                                src="<?php echo htmlspecialchars($productPictureFolderPath . $productImage); ?>"
                                                alt="Product Preview"
                                                style="width: 100%; height: 100%;">
                                        </div>

                                    </div>

                                    <div class="text-center">

                                        <label for="imageInput" class="btn btn-outline-dark btn-sm rounded-pill px-4">
                                            <i class="bi bi-upload me-2"></i> Choose Photo
                                        </label>

                                        <input class="d-none" type="file" id="imageInput" accept="image/png, image/jpeg, image/jpg" name="productImage">
                                        <div class="form-text mt-2"> Allowed: PNG, JPG, JPEG (Max: 10MB) </div>

                                    </div>

                                </div>

                            </div>

                            <div class="col-md-8 ps-md-5">

                                <div class="row">

                                    <div class="col-md-6 mb-3">

                                        <label for="productCode" class="form-label fw-bold text-secondary"> Product Code: </label>

                                        <input type="text" class="form-control" id="productCode" name="productCode" placeholder="e.g. PM 1" value="<?php echo htmlspecialchars($productCode); ?>" required>

                                    </div>

                                    <div class="col-md-6 mb-3">

                                        <label for="productCategory" class="form-label fw-bold text-secondary"> Product Category: </label>

                                        <select class="form-select bg-light" id="productCategory" name="productCategory">

                                            <option selected disabled value=""> Select Product Category </option>
                                            <?php
                                            $getCategories = $conn->prepare("SELECT * FROM categories_table WHERE is_available = 1 ORDER BY created_at DESC");
                                            $getCategories->execute();

                                            $queryResult = $getCategories->get_result();

                                            while ($categoryData = $queryResult->fetch_array()) {
                                            ?>
                                                <option value="<?php echo htmlspecialchars($categoryData["category_id"]); ?>" <?php echo htmlspecialchars($productCategory === $categoryData["category_id"] ? "selected" : ""); ?>> <?php echo htmlspecialchars($categoryData["category_name"]); ?> </option>
                                            <?php
                                            }
                                            ?>
                                            <option value=""> N/A </option>

                                        </select>
                                    </div>

                                    <div class="col-12 mb-3">

                                        <label for="productName" class="form-label fw-bold text-secondary"> Product Name: </label>
                                        <input type="text" class="form-control" id="productName" name="productName" placeholder="Enter Full Product Name" value="<?php echo htmlspecialchars($productName); ?>" required>

                                    </div>

                                    <div class="mb-3">

                                        <label for="productPrice" class="form-label fw-bold"> Product Price (Php): </label>

                                        <input type="number"
                                            class="form-control"
                                            id="productPrice"
                                            name="productPrice"
                                            placeholder="0.00"
                                            step="0.01"
                                            value="<?php echo htmlspecialchars($productPrice); ?>"
                                            required>

                                    </div>

                                    <div class="col-12 mb-3">

                                        <label for="productDescription" class="form-label fw-bold text-secondary"> Product Description: </label>
                                        <textarea class="form-control bg-light" id="productDescription" name="productDescription" rows="4" placeholder="Write a short description of the product..."><?php echo htmlspecialchars($productDescription); ?></textarea>

                                    </div>

                                </div>

                                <div class="text-end mt-4 pt-3 border-top">

                                    <button type="submit" class="btn btn-warning px-5 fw-bold shadow-sm" name="submitProductEditDetails">
                                        <i class="bi bi-check-circle me-2"></i> Save Product
                                    </button>

                                </div>
                            </div>

                        </form>

                    </div>

                </div>

            </div>

            <div class="col-md-12 mt-2">

                <div class="card">

                    <div class="card-header d-flex justify-content-between align-items-center">

                        <div class="header-title d-flex justify-content-between align-items center">
                            <h4 class="card-title"> <?php echo htmlspecialchars($productData->product_name); ?>'s Product Ingredients </h4>
                        </div>

                        <a href="#" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addProductIngredient">
                            <i class="bi bi-plus-lg"></i>
                            Add Ingredient
                        </a>

                    </div>

                    <div class="card-body">

                        <div class="col-lg-12">

                            <div class="table-responsive">

                                <table class="table table-striped align-middle datatable">

                                    <thead>

                                        <tr>

                                            <th> Ingredient Name </th>
                                            <th> Ingredient Quantity </th>
                                            <th> Action </th>

                                        </tr>

                                    </thead>

                                    <tbody>

                                        <?php
                                        $getProductIngredients = $conn->prepare("SELECT 
                                                                            pi.*,
                                                                            it.ingredient_name,
                                                                            it.unit
                                                                        FROM ingredients_table it
                                                                        LEFT JOIN product_ingredients_table pi
                                                                        ON it.ingredient_id = pi.ingredient_id
                                                                        LEFT JOIN products_table p
                                                                        ON pi.product_id = p.product_id
                                                                        WHERE p.product_id = ?
                                                                        ");
                                        $getProductIngredients->bind_param("i", $productId);
                                        $getProductIngredients->execute();

                                        $productIngredientsQueryResult = $getProductIngredients->get_result();

                                        while ($productIngredientData = $productIngredientsQueryResult->fetch_array()) {
                                        ?>
                                            <tr>

                                                <td class="fw-bold">
                                                    <?php echo htmlspecialchars($productIngredientData["ingredient_name"]); ?>
                                                </td>

                                                <td>
                                                    <?php echo htmlspecialchars(convertUnit($productIngredientData["quantity"], $productIngredientData["unit"])); ?>
                                                </td>

                                                <td class="export-ignore">
                                                    <div class="d-flex align-items-center justify-content-center gap-2">

                                                        <div>
                                                            <button
                                                                class="btn btn-warning btn-sm"
                                                                data-bs-toggle="modal"
                                                                data-bs-target="#updateIngredient<?php echo htmlspecialchars($productIngredientData["ingredient_item_id"]); ?>"
                                                                title="Edit Ingredient"
                                                                >
                                                                <i class="bi bi-pencil square mr-0"></i>
                                                            </button>
                                                        </div>

                                                        <div>
                                                            <form action="../process/admin/ingredientManagement.php" method="POST" id="removeIngredientForm">

                                                                <input type="hidden" name="removeProductIngredient" value="1">
                                                                <input type="hidden" name="productName" value="<?php echo htmlspecialchars($productData->product_name); ?>">
                                                                <input type="hidden" name="ingredientItemId" value="<?php echo htmlspecialchars($productIngredientData["ingredient_item_id"]); ?>">
                                                                <input type="hidden" name="productId" value="<?php echo htmlspecialchars($productIngredientData["product_id"]); ?>">

                                                                <button
                                                                    type="submit"
                                                                    class="btn btn-danger btn-sm"
                                                                    title="Remove Ingredient"
                                                                    onclick="confirmAction(
                                                                                        event,
                                                                                        this.form,
                                                                                        'removeIngredientForm',
                                                                                        'Remove Ingredient: <?php echo htmlspecialchars($productIngredientData['ingredient_name']); ?>?',
                                                                                        'warning',
                                                                                        'Are you sure you want to remove this ingredient?',
                                                                                        'Remove Ingredient',
                                                                                        '#dc3545'
                                                                                    )">
                                                                    <i class="bi bi-trash mr-0"></i>
                                                                </button>
                                                            </form>
                                                        </div>

                                                    </div>

                                                </td>

                                            </tr>

                                            <div class="modal fade" id="updateIngredient<?php echo htmlspecialchars($productIngredientData["ingredient_item_id"]); ?>" tabindex="-1" aria-labelledby="addMultipleInventoryModal" aria-hidden="true">

                                                <div class="modal-dialog modal-md modal-dialog-centered">

                                                    <div class="modal-content">

                                                        <div class="modal-header">
                                                            <h5 class="modal-title" id="updateIngredient<?php echo htmlspecialchars($productIngredientData["ingredient_item_id"]); ?>"> Update Item: <?php echo htmlspecialchars($productIngredientData["ingredient_name"]); ?> </h5>

                                                            <button type="button" class="btn-close bg-transparent border border-0" data-bs-dismiss="modal" aria-label="Close">
                                                            </button>
                                                        </div>

                                                        <form action="../process/admin/ingredientManagement.php" id="quantityUpdateForm" method="POST" data-toggle="validator">

                                                            <input type="hidden" name="productName" value="<?php echo htmlspecialchars($productData->product_name); ?>">
                                                            <input type="hidden" name="ingredientItemId" value="<?php echo htmlspecialchars($productIngredientData["ingredient_item_id"]); ?>">
                                                            <input type="hidden" name="productId" value="<?php echo htmlspecialchars($productId); ?>">
                                                            <input type="hidden" name="ingredientId" value="<?php echo htmlspecialchars($productIngredientData["ingredient_id"]); ?>">

                                                            <div class="modal-body">

                                                                <div class="row">

                                                                    <div class="col-md-12">

                                                                        <div class="form-group">

                                                                            <label> Ingredient Quantity in <?php echo htmlspecialchars(formatUnit($productIngredientData["unit"])); ?> </label>

                                                                            <input
                                                                                type="number"
                                                                                name="ingredientQuantity"
                                                                                class="form-control"
                                                                                placeholder="Enter Item Quantity"
                                                                                value="<?php echo htmlspecialchars($productIngredientData["quantity"]); ?>"
                                                                                required />

                                                                        </div>

                                                                    </div>

                                                                </div>

                                                            </div>

                                                            <div class="modal-footer">
                                                                <button type="button" class="btn btn-danger" data-bs-dismiss="modal">
                                                                    <i class="bi bi-x-lg"></i>
                                                                    Cancel
                                                                </button>

                                                                <button type="submit" class="btn btn-primary" name="updateProductIngredient">
                                                                    <i class="bi bi-pencil"></i>
                                                                    Update Quantity
                                                                </button>
                                                            </div>

                                                        </form>

                                                    </div>

                                                </div>

                                            </div>
                                        <?php
                                        }
                                        ?>

                                    </tbody>

                                </table>
                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </section>

</main>


<div class="modal fade" id="addProductIngredient" tabindex="-1" aria-hidden="true">

    <div class="modal-dialog modal-md modal-dialog-centered">

        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title" id="addProductItem">
                    Add Ingredient For: <?php echo htmlspecialchars($productData->product_name); ?>
                </h5>

                <button type="button" class="btn-close bg-transparent border border-0" data-bs-dismiss="modal" aria-label="Close">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>

            <form action="../process/admin/ingredientManagement.php" method="POST">

                <input type="hidden" name="productName" value="<?php echo htmlspecialchars($productData->product_name); ?>">
                <input type="hidden" name="productId" value="<?php echo htmlspecialchars($productId); ?>">

                <div class="modal-body">

                    <div class="row">

                        <div class="col-md-12 mb-1">

                            <label class="form-label" for="ingredientsList"> Select Item </label>

                            <div class="input-group mb-2">

                                <div class="input-group-prepend">
                                    <label class="input-group-text" for="itemsList"> Ingredients </label>
                                </div>

                                <select id="ingredientsList" class="form-select" name="ingredientId" required>
                                    <?php
                                    $ingredientsList = $conn->prepare("SELECT ingredient_id, ingredient_name, unit FROM ingredients_table ORDER BY ingredient_name");
                                    $ingredientsList->execute();

                                    $ingredientsQueryResult = $ingredientsList->get_result();

                                    while ($ingredientData = $ingredientsQueryResult->fetch_array()) {
                                    ?>
                                        <option value="<?php echo $ingredientData["ingredient_id"]; ?>">
                                            <?php echo $ingredientData["ingredient_name"] . " (" . $ingredientData["unit"]. ")"; ?>
                                        </option>";
                                    <?php
                                    }
                                    ?>
                                </select>

                            </div>

                        </div>

                        <div class="col-md-12">

                            <div class="form-group">

                                <label> Item Quantity </label>

                                <input
                                    type="number"
                                    name="ingredientQuantity"
                                    class="form-control"
                                    placeholder="Enter Ingredient Quantity"
                                    step="1"
                                    min="1"
                                    value="1"
                                    required />

                            </div>

                        </div>

                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal">
                        <i class="bi bi-x-lg"></i>
                        Cancel
                    </button>

                    <button type="submit" class="btn btn-success" name="addProductIngredient">
                        <i class="bi bi-plus"></i>
                        Add Ingredient
                    </button>
                </div>

            </form>

        </div>

    </div>

</div>