<?php
    $getProductList = $conn->prepare("SELECT 
                                                pt.*,
                                                c.category_name 
                                            FROM products_table pt
                                            LEFT JOIN categories_table c
                                            ON pt.product_category = c.category_id
                                            WHERE c.is_available = 1 
                                            ORDER BY pt.product_solds DESC 
                                            LIMIT 4");
    $getProductList->execute();

    $productsQueryResult = $getProductList->get_result();

    if($productsQueryResult->num_rows > 0) {
?>

<section id="dish" class="p_3 bg-light carousel_p">

    <div class="container-xl">

        <div class="dish_1 row mb-4">

            <div class="col-md-8">

                <div class="dish_1l">
                    <h1> Most Popular Dishes </h1>

                    <p class="mb-0 mt-3">
                        Discover our customer favorites—from sizzling grilled specials to savory snacks and hearty ramen bowls, loved by everyone who visits!
                    </p>
                </div>

            </div>

        </div>

        <div class="dish_2 row">

            <div class="col-md-12">

                <div id="carouselExampleCaptions2" class="carousel slide" data-bs-ride="carousel">

                    <div class="carousel-inner">

                        <div class="carousel">

                            <div class="dish_2i row">

                                <?php
                                    while($productData = $productsQueryResult->fetch_array()) {
                                        $productImage = $productData["feature_photo"];

                                        if(empty($productImage) || $productImage === null || !file_exists($productPictureFolderPath . $productImage)) {
                                            $productImage = "default-product-image.png";
                                        }
                                ?>  

                                <div class="col-md-3 col-sm-6">

                                    <div class="dish_2i1m">

                                        <div class="dish_2i1m1 position-relative">

                                            <div class="dish_2i1m1i">

                                                <div class="grid clearfix">

                                                    <figure class="effect-jazz mb-0">

                                                        <img src="<?php echo htmlspecialchars($productPictureFolderPath . $productImage) ?>" class="w-100" alt="Product Image" width="200px" height="200px">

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

                                                        <h5 class="mb-0 fs-5">

                                                            <span>
                                                                <?php echo htmlspecialchars($productData["product_name"]); ?>
                                                           </span>

                                                        </h5>

                                                    </div>

                                                </div>

                                                <div class="col-md-4 pe-0 col-4">

                                                    <div class="dish_2i1m2ir bg_yell text-center p-2">
                                                        <h5 class="mb-0"> Php. <?php echo htmlspecialchars($productData["product_price"]); ?> </h5>
                                                    </div>

                                                </div>

                                            </div>

                                        </div>

                                        <div class="dish_2i1m3 mt-3">
                                            <p class="mb-2">
                                                <?php echo htmlspecialchars($productData["product_description"]); ?>
                                            </p>

                                            <span class="text-warning font_14">
                                                <?php echo htmlspecialchars($productData["product_solds"]); ?> Solds
                                            </span>
                                        </div>
                                    </div>
                                </div>

                                <?php
                                    }
                                ?>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>

<?php
    }
?>