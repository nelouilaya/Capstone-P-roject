<?php
$getCategories = $conn->prepare("SELECT * FROM categories_table WHERE is_available = 1 ORDER BY category_id ASC");
$getCategories->execute();

$categoriesQueryResult = $getCategories->get_result();

if ($categoriesQueryResult->num_rows > 0) {
?>

    <div class="about_h2 row">

        <div class="col-md-8">

            <div class="about_h2l">
                <h1> What's your craving today? </h1>

                <p class="mb-0 mt-3">
                    From savory starters to sweet desserts, Groove Monkey Bistro has something to delight every taste.
                </p>
            </div>

        </div>

    </div>

    <div class="about_h3 row mt-4">

        <?php
        while ($categoryData = $categoriesQueryResult->fetch_array()) {

            $categoryImage = $categoryData["feature_photo"];

            if (empty($categoryImage) || $categoryImage === null || !file_exists($categoryPictureFolderPath . $categoryImage)) {
                $categoryImage = "default-category-image.png";
            }
        ?>

            <div class="col-md-6">

                <div class="about_h3l bg-light p-4">

                    <div class="about_h3li row">

                        <div class="col-md-2 col-2">

                            <div class="about_h3lil">
                                <img src="<?php echo htmlspecialchars($categoryPictureFolderPath . $categoryImage); ?>" class="w-100" alt="Category Image" width="75px" height="75px">
                            </div>

                        </div>

                        <div class="col-md-10 col-10">

                            <div class="about_h3lir">

                                <h4> <?php echo htmlspecialchars($categoryData["category_name"]); ?> </h4>

                                <p class="mb-0">
                                    <?php echo htmlspecialchars($categoryData["category_description"]); ?>
                                </p>

                            </div>
                        </div>

                    </div>

                </div>

            </div>

        <?php
        }
        ?>

    </div>

<?php
}
?>