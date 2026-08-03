<?php
include_once "../includes/users/titlepage.php";
?>

<section id="shop" class="p_3">

    <div class="container-xl">

        <div class="dish_2i row">

            <?php
            $getProductsList = $conn->prepare("SELECT
                                                p.product_id,
                                                p.feature_photo,
                                                p.product_code,
                                                p.product_name,
                                                p.product_price,
                                                COALESCE(p.product_description, 'No description.') AS product_description,
                                                p.product_solds,
                                                COALESCE(c.category_name, 'N/A') AS category_name,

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
                                            ORDER BY p.product_solds DESC; 
                                                ");
            $getProductsList->execute();

            $productsQueryResult = $getProductsList->get_result();

            while ($productData = $productsQueryResult->fetch_array()) {
                $productImage = $productData["feature_photo"];
                if(empty($productImage) || $productImage === null || !file_exists($productPictureFolderPath . $productImage)) {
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
                            <div class="mb-0 d-flex justify-content-center align-items-center gap-3 text-center">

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