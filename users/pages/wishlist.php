<?php
include_once "../includes/users/titlepage.php";
?>

<section id="cart" class="p_3">

    <div class="container-xl">

        <div class="cart_1 row">

            <div class="col-md-12">

                <div class="table-responsive">

                    <table class="table align-middle">

                        <tbody>

                            <tr>
                                <th class="fw-bold"> Product </th>
                                <th class="fw-bold"> Price </th>
                                <th class="fw-bold"> Options </th>
                            </tr>

                            <?php
                            $getWishlistProducts = $conn->prepare("SELECT
                                                                        wt.*,
                                                                        pt.*,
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
                                                                    FROM wishlist_table wt
                                                                    LEFT JOIN products_table pt
                                                                    ON wt.product_id = pt.product_id
                                                                    LEFT JOIN product_ingredients_table pi
                                                                    ON pt.product_id = pi.product_id
                                                                    LEFT JOIN ingredients_table i
                                                                    ON pi.ingredient_id = i.ingredient_id
                                                                    WHERE wt.added_by = ?
                                                                    GROUP BY wt.wishlist_id
                                                                    ORDER BY wt.added_at DESC");

                            $getWishlistProducts->bind_param("s", $username);
                            $getWishlistProducts->execute();
                            $wishlistQueryResult = $getWishlistProducts->get_result();

                            if ($wishlistQueryResult->num_rows > 0) {
                                while ($wishlistData = $wishlistQueryResult->fetch_array()) {
                                    $productImage = $wishlistData["feature_photo"];
                                    $isAvailable = $wishlistData["availability_status"];

                                    if (empty($productImage) || $productImage === null || !file_exists($productPictureFolderPath . $productImage)) {
                                        $productImage = "default-product-image.png";
                                    }
                            ?>
                                    <tr>

                                        <td style="width: 75%;">
                                            <a href="home.php?page=menu-details&product-id=<?php echo htmlspecialchars(base64_encode($wishlistData["product_id"])); ?>">
                                                <img src="<?php echo htmlspecialchars($productPictureFolderPath . $productImage); ?>" alt="Product Image" class="float-start me-3" width="150" height="150">

                                                <h5 class="fs-6 mt-3">
                                                    <?php echo htmlspecialchars($wishlistData["product_name"]); ?>
                                                </h5>


                                                <p class="mb-0 text-sm text-muted">
                                                    <?php echo htmlspecialchars($wishlistData["product_description"]); ?>
                                                </p>
                                            </a>

                                        </td>

                                        <td>
                                            <h6 class="mb-0"> Php. <?php echo htmlspecialchars(amountFormatter($wishlistData["product_price"])); ?> </h6>
                                        </td>

                                        <td>
                                            <div class="d-flex align-items-center gap-1">
                                                
                                                <?php if($isAvailable === 1) { ?>

                                                    <!-- Add to Cart -->
                                                    <form action="../process/users/orderManagement.php" method="POST">
                                                        <input type="hidden" name="productId" value="<?php echo htmlspecialchars(base64_encode($wishlistData["product_id"])); ?>">
                                                        <button type="submit" name="addToCart" class="d-block btn btn-outline-success" title="Add to Cart">
                                                            <i class="bi bi-basket2-fill"></i>
                                                        </button>
                                                    </form>

                                                <?php } else { ?>
                                                    <span class="text-danger" style="font-style: italic; font-size: 13px;">
                                                        Not Available
                                                    </span>
                                                <?php } ?>

                                                <!-- Remove from Wishlist -->
                                                <form action="../process/users/wishlistManagement.php" method="POST" id="removeProductFromWishlistForm">
                                                    
                                                    <input type="hidden" name="wishlistId" value="<?php echo htmlspecialchars(base64_encode($wishlistData["wishlist_id"])); ?>">
                                                    <input type="hidden" name="removeFromWishlist" value="1">
                                                    
                                                    <button 
                                                    type="submit" 
                                                    class="d-block btn btn-outline-danger" 
                                                    onclick="confirmAction(
                                                        event,
                                                        this.form,
                                                        'removeProductFromWishlistForm',
                                                        'Remove Product?',
                                                        'question',
                                                        'Are you sure you want to remove this product from wishlist?',
                                                        'Remove Product',
                                                        '#dc3545'
                                                    )"
                                                    title="Remove from Wishlist">
                                                        <i class="bi bi-trash-fill"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>


                                    </tr>
                            <?php
                                }
                            } else {
                            ?>

                            <tr>
                                <td colspan="3">
                                    <div class="text-center py-5">
                                        <i class="bi bi-heartbreak-fill fs-1 text-muted mb-3"></i>
                                        <h5 class="text-muted">Your wishlist is empty</h5>
                                        <p class="text-muted">Start adding your favorite products to see them here.</p>
                                        <a href="home.php?page=menu" class="btn btn-outline-warning mt-2">Browse Products</a>
                                    </div>
                                </td>
                            </tr>

                            <?php
                                }
                            ?>

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </div>

</section>

<!-- Most Popular Dishes (Dynamic and Queried from Database) -->
<?php
$getProductsList = $conn->prepare("SELECT
                                    p.product_id,
                                    p.feature_photo,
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

                                GROUP BY p.product_id
                                ORDER BY p.product_solds DESC  
                                LIMIT 4
                            ");
$getProductsList->execute();

$productsQueryResult = $getProductsList->get_result();

if ($productsQueryResult->num_rows > 0) {
?>
    <section id="dish" class="p_3 bg-light carousel_p">

        <div class="container-xl">

            <div class="dish_1 row mb-4">

                <div class="col-md-12">

                    <div class="dish_1l">
                        <h1> You Might Also Like our Most Popular Dishes! </h1>

                        <p class="mb-0 mt-3">
                            Discover our customer favorites—from sizzling grilled specials to savory snacks and hearty ramen bowls, loved by everyone who visits!
                        </p>
                    </div>


                </div>

            </div>

            <div class="dish_2i row">

                <?php
                while ($productData = $productsQueryResult->fetch_array()) {

                    $productImage = $productData["feature_photo"];
                                    $isAvailable = $productData["availability_status"];

                                    if (empty($productImage) || $productImage === null || !file_exists($productPictureFolderPath . $productImage)) {
                                        $productImage = "default-product-image.png";
                                    }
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