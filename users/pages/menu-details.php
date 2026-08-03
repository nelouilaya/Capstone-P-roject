<?php
$productId = htmlspecialchars(base64_decode($_GET["product-id"]));

try {

    $validateProduct = $conn->prepare("SELECT
                                            pt.*,
                                            c.category_name,
                                            CASE
                                                -- No ingredients required
                                                WHEN COUNT(pi.product_id) = 0 THEN 1

                                                -- All ingredients sufficient
                                                WHEN COUNT(pi.product_id) = COUNT(
                                                    CASE
                                                        WHEN i.amount >= pi.quantity THEN 1
                                                    END
                                                ) THEN 1

                                                -- Some ingredients insufficient
                                                ELSE 0
                                            END AS availability_status
                                        FROM products_table pt
                                        LEFT JOIN categories_table c
                                        ON pt.product_category = c.category_id
                                        LEFT JOIN product_ingredients_table pi
                                        ON pt.product_id = pi.product_id
                                        LEFT JOIN ingredients_table i
                                        ON pi.ingredient_id = i.ingredient_id
                                        WHERE pt.product_id = ?
                                        GROUP BY pt.product_id
                                        LIMIT 1
                                        ");
    $validateProduct->bind_param("i", $productId);
    $validateProduct->execute();

    $productQueryResult = $validateProduct->get_result();

    if ($productQueryResult->num_rows === 1) {
        $productData = $productQueryResult->fetch_object();
        $productImage = $productData->feature_photo;
        $productName = $productData->product_name;
        $productDescription = $productData->product_description;
        $productPrice = $productData->product_price;
        $productSolds = $productData->product_solds;
        $categoryId = $productData->product_category;
        $categoryName = $productData->category_name;
        $isAvailable = $productData->availability_status;

        if (empty($productImage) || $productImage === null || !file_exists($productPictureFolderPath . $productImage)) {
            $productImage = "default-product-image.png";
        }
    } else {
        notification("error", "Invalid Product", "Invalid product! Please try again.");
        header("Location: home.php?page=menu");
        exit();
    }
} catch (mysqli_sql_exception $e) {

    notification("error", "Invalid Product", "Something went wrong! Please try again.");
    header("Location: home.php?page=menu");
    exit();
}
?>

<?php
include_once "../includes/users/titlepage.php";
?>

<section id="detail" class="p_3">

    <div class="container-xl">

        <div class="detail_1 row">
            <div class="col-md-6">
                <div class="detail_1l">
                    <div id="carouselExampleCaptions" class="carousel slide" data-bs-ride="carousel">
                        <div class="carousel-inner">

                            <div class="carousel-item active">

                                <img src="<?php echo htmlspecialchars($productPictureFolderPath . $productImage); ?>" class="d-block w-100" alt="Product Image">

                            </div>
                        </div>

                    </div>

                </div>

            </div>

            <div class="col-md-6">

                <div class="detail_1r">

                    <div class="dish_2i1m2i row mx-0 bg-light">

                        <div class="col-md-8 col-8">
                            <div class="dish_2i1m2il">
                                <h5 class="mb-0">
                                    <?php echo htmlspecialchars($productName); ?>
                                </h5>
                            </div>
                        </div>

                        <div class="col-md-4 pe-0 col-4">
                            <div class="dish_2i1m2ir bg_yell text-center p-3">
                                <h4 class="mb-0"> Php. <?php echo htmlspecialchars(amountFormatter($productPrice)); ?> </h4>
                            </div>
                        </div>
                    </div>

                    <div class="detail_1ri">

                        <h6 class="font_14 mt-4">

                            <span class="col_yell me-1">
                                <?php echo htmlspecialchars($productSolds); ?> Sold
                            </span>

                        </h6>

                        <p class="mt-3">
                            <?php echo htmlspecialchars($productDescription); ?>
                        </p>

                        <p class="mt-3">
                            Here are the steps on how to order:
                        </p>

                    </div>

                    <div class="detail_1ri1">

                        <div class="detail_1ri1i row">

                            <div class="col-md-4">
                                <div class="detail_1ri1il">
                                    <h3 class="col_yell heading"> 01 </h3>
                                    <h5 class="fs-6 mt-3 mb-3"> Add to the cart and place an order. </h5>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="detail_1ri1il">
                                    <h3 class="col_yell heading"> 02 </h3>
                                    <h5 class="fs-6 mt-3 mb-3"> Select your phone number and address. </h5>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="detail_1ri1il">
                                    <h3 class="col_yell heading"> 03 </h3>
                                    <h5 class="fs-6 mt-3 mb-3"> Enjoy your favorite food at home! </h5>
                                </div>
                            </div>

                        </div>

                    </div>

                    <div class="detail_1ri2 mt-4">

                        <?php if($isAvailable === 1) { ?>

                            <form action="../process/users/orderManagement.php" method="POST">

                                <input type="hidden" name="productId" value="<?php echo htmlspecialchars(base64_encode($productId)); ?>">

                                <button class="button pt-3 pb-3 border border-0" type="submit" name="addToCart">
                                    Add to Cart
                                </button>

                            </form>

                        <?php } else { ?>
                            <p class="text-danger mb-0"> Not Available </p>
                        <?php } ?>

                        <?php
                            $validateFromWishlist = $conn->prepare("SELECT * FROM wishlist_table WHERE added_by = ? AND product_id = ? LIMIT 1");
                            $validateFromWishlist->bind_param("si", $username, $productId);
                            $validateFromWishlist->execute();

                            $validateQueryResult = $validateFromWishlist->get_result();

                            if($validateQueryResult->num_rows === 0) {
                        ?>
                            <form action="../process/users/wishlistManagement.php" method="POST">

                                <input type="hidden" name="productId" value="<?php echo htmlspecialchars(base64_encode($productId)); ?>">

                                <button type="submit" class="mt-3 mb-0 bg-transparent border border-0" name="addToWishlist">
                                    <i class="bi bi-heart me-1"></i>
                                    Add To Wishlist
                                </button>

                            </form>
                        <?php
                            } else {
                                $wishlistId = $validateQueryResult->fetch_object()->wishlist_id;
                        ?>
                            <form action="../process/users/wishlistManagement.php" method="POST">

                                <input type="hidden" name="wishlistId" value="<?php echo htmlspecialchars(base64_encode($wishlistId)); ?>">

                                <button type="submit" class="mt-3 mb-0 bg-transparent border border-0" name="removeFromWishlist">
                                    <i class="bi bi-heart-fill me-1"></i>
                                    Already in Wishlist
                                </button>

                            </form>
                        <?php
                            }
                        ?>

                    </div>

                </div>

            </div>

        </div>

        <div class="detail_2 row mt-5">

            <div class="col-md-12">

                <ul class="nav nav-tabs mb-0">

                    <li class="nav-item d-inline-block me-2">
                        <a href="#description" data-bs-toggle="tab" aria-expanded="false" class="nav-link active">
                            <span class="d-md-block"> Menu Description </span>
                        </a>
                    </li>

                </ul>

            </div>

        </div>

        <div class="detail_3 row">

            <div class="col-md-12">

                <div class="tab-content border_1 border-top-0 p-4">

                    <div class="tab-pane active" id="description">

                        <h5 class="mb-3"> Menu Description </h5>

                        <div class="profilei">
                            <p>
                                <?php echo htmlspecialchars($productDescription); ?>
                            </p>
                        </div>
                    </div>

                </div>

            </div>

        </div>

    </div>

</section>

<?php
$getProductsList = $conn->prepare("SELECT
                                    p.product_id,
                                    COALESCE(p.feature_photo, 'default-product-image.png') AS product_image,
                                    p.product_code,
                                    p.product_name,
                                    p.product_price,
                                    COALESCE(p.product_description, 'No description.') AS product_description,
                                    p.product_solds,
                                    COALESCE(c.category_name, 'N/A') AS 'category_name',

                                    CASE
                                        -- No ingredients required
                                        WHEN COUNT(pi.product_id) = 0 THEN 1

                                        -- All ingredients sufficient
                                        WHEN COUNT(pi.product_id) = COUNT(
                                            CASE
                                                WHEN i.amount >= pi.quantity THEN 1
                                            END
                                        ) THEN 1

                                        -- Some ingredients insufficient
                                        ELSE 0
                                    END AS availability_status

                                FROM products_table p

                                LEFT JOIN categories_table c
                                ON p.product_category = c.category_id

                                LEFT JOIN product_ingredients_table pi
                                ON p.product_id = pi.product_id

                                LEFT JOIN ingredients_table i
                                ON pi.ingredient_id = i.ingredient_id

                                WHERE p.product_category = ? AND p.product_id != ?
                                GROUP BY p.product_id
                                ORDER BY p.product_price DESC  
                                ");
$getProductsList->bind_param("ii", $categoryId, $productId);
$getProductsList->execute();

$productsQueryResult = $getProductsList->get_result();

if($productsQueryResult->num_rows > 0) {
?>
    <section id="dish" class="p_3 bg-light carousel_p">

        <div class="container-xl">

            <div class="dish_1 row mb-4">

                <div class="col-md-12">

                    <div class="dish_1l">

                        <h2> Menus with the same Category: <?php echo htmlspecialchars($categoryName); ?> </h2>

                        <p class="mb-0 mt-3">
                            Craving something similar? Check out more of our <?php echo htmlspecialchars($categoryName); ?> favorites — same category, same bold flavors, all made fresh and ready to enjoy.
                        </p>

                    </div>

                </div>

            </div>

            <div class="dish_2i row">

                <?php
                    while ($productData = $productsQueryResult->fetch_array()) {
                        $productImage = $productData["product_image"];
                        $isAvailable = $productData["availability_status"];
                ?>
                    <div class="col-md-3 col-sm-6 d-flex mb-3">

                        <div class="dish_2i1m h-100 d-flex flex-column w-100 p-2">

                            <div class="dish_2i1m1 position-relative">

                                <div class="dish_2i1m1i">
                                    <div class="grid clearfix">
                                        <figure class="effect-jazz mb-0">
                                            <img src="<?php echo htmlspecialchars($productPictureFolderPath . $productImage); ?>"
                                                class="w-100 product-img"
                                                alt="Product Image">
                                        </figure>
                                    </div>
                                </div>

                                <div class="dish_2i1m1i1 position-absolute top-0 text-end p-3 w-100">
                                    <h6 class="mb-0">
                                        <span class="d-inline-block bg-success p-2 text-white px-4">
                                            <?php echo htmlspecialchars($productData["category_name"]); ?>
                                        </span>
                                    </h6>
                                </div>

                            </div>

                            <div class="dish_2i1m2">

                                <div class="dish_2i1m2i row mx-0 bg-white">

                                    <div class="col-md-8 col-8">
                                        <div class="dish_2i1m2il">
                                            <h4 class="mb-0 fs-6 text-truncate">
                                                <?php echo htmlspecialchars($productData["product_name"]); ?>
                                            </h4>
                                        </div>
                                    </div>

                                    <div class="col-md-4 pe-0 col-4">
                                        <div class="dish_2i1m2ir bg_yell text-center p-3">
                                            <h6 class="mb-0">
                                                Php. <?php echo htmlspecialchars(amountFormatter($productData["product_price"])); ?>
                                            </h6>
                                        </div>
                                    </div>

                                </div>

                            </div>

                            <!-- FLEX GROW SECTION -->
                            <div class="dish_2i1m3 mt-3 d-flex flex-column flex-grow-1">

                                <p class="mb-2 product-desc">
                                    <?php echo htmlspecialchars($productData["product_description"]); ?>
                                </p>

                                <span class="text-warning font_14 mb-2">
                                    <?php echo htmlspecialchars($productData["product_solds"]); ?> Sold
                                </span>

                                <!-- PUSH BUTTONS TO BOTTOM -->
                                <div class="mb-0 mt-auto d-flex justify-content-center align-items-center gap-2 text-center">

                                    <a class="info-button bg-success btn-sm" href="home.php?page=menu-details&product-id=<?php echo htmlspecialchars(base64_encode($productData["product_id"])); ?>">
                                        Info
                                    </a>

                                    <?php if($isAvailable === 1) { ?>

                                        <form action="../process/users/orderManagement.php" method="POST">
                                            <input type="hidden" name="productId" value="<?php echo htmlspecialchars(base64_encode($productData["product_id"])); ?>">

                                            <button class="button btn-sm border border-0" name="addToCart">
                                                Add to Cart
                                            </button>
                                        </form>

                                    <?php } else { ?>
                                        <p class="text-danger mt-3 w-100">
                                            Not Available
                                        </p>
                                    <?php } ?>

                                </div>

                            </div>

                        </div>

                    </div>
                <?php
                    }
                ?>

            </div>

        </div>

    </section>
<?php
}
?>