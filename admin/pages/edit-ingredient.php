<?php
    checkAccess($userType);
    
    $ingredientId = htmlspecialchars(base64_decode($_GET["ingredient-id"]));

    try {
        $validateIngredient = $conn->prepare("SELECT * FROM ingredients_table WHERE ingredient_id = ? LIMIT 1");
        $validateIngredient->bind_param("i", $ingredientId);
        $validateIngredient->execute();

        $ingredientQueryResult = $validateIngredient->get_result();

        if($ingredientQueryResult->num_rows === 1) {
            $ingredientData = $ingredientQueryResult->fetch_object();

            $ingredientName = $ingredientData->ingredient_name;
            $ingredientAmount = $ingredientData->amount;
            $ingredientUnit = $ingredientData->unit;
            $ingredientDescription = $ingredientData->ingredient_description;
            $ingredientImage = $ingredientData->feature_photo;

            if(empty($ingredientImage) || $ingredientImage === null || !file_exists($ingredientsPictureFolderPath . $ingredientImage)) {
                $ingredientImage = "default-ingredient-image.png";
            }
        }

        else {
            notification("error", "Invalid Ingredient", "Invalid ingredient! Please try again.");
            header("Location: home.php?page=ingredients-list");
        exit();
        }
    }

    catch(mysqli_sql_exception $e) {
        notification("error", "Invalid Ingredient", "Something went wrong! Please try again.");
        header("Location: home.php?page=ingredients-list");
        exit();
    }
?>

<main class="id" id="main">

    <div class="pagetitle">

        <h1> <?php echo htmlspecialchars($pageTitles[$pageName]); ?> </h1>
        <nav>

            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="home.php?page=dashboard"> Home </a></li>
                <li class="breadcrumb-item"><a href="home.php?page=ingredients-list"> Ingredients List </a></li>
                <li class="breadcrumb-item active"> <?php echo htmlspecialchars($pageTitles[$pageName]. ": " . $ingredientName); ?> </li>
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
                                <h4 class="fw-bold mb-0"> Edit Ingredient: <?php echo htmlspecialchars($ingredientName); ?> </h4>
                            </div>

                        </div>
 
                        <p class="text-muted small"> Fill in the changes you want to your ingredient. </p>

                        <hr class="text-secondary opacity-25">

                        <form class="row g-4" action="../process/admin/productManagement.php" method="POST" enctype="multipart/form-data" autocomplete="off">

                            <input type="hidden" name="ingredientId" value="<?php echo base64_encode($ingredientId); ?>">
                            
                            <div class="col-md-4 border-end">

                                <div class="p-3">

                                    <label class="form-label fw-bold d-block mb-3 text-secondary"> Ingredient Image: </label>

                                    <div class="position-relative mb-3 group">

                                        <div class="d-flex align-items-center justify-content-center bg-light border border-2 border-dashed rounded-3" style="width: 100%; height: 300px; overflow: hidden; transition: all 0.3s ease;" id="drop-zone">

                                            <img id="imagePreview"
                                                src="<?php echo htmlspecialchars($ingredientsPictureFolderPath . $ingredientImage); ?>"
                                                alt="Product Preview"
                                                style="width: 100%; height: 100%;">
                                        </div>

                                    </div>

                                    <div class="text-center">

                                        <label for="imageInput" class="btn btn-outline-dark btn-sm rounded-pill px-4">
                                            <i class="bi bi-upload me-2"></i> Choose Photo
                                        </label>

                                        <input class="d-none" type="file" id="imageInput" accept="image/png, image/jpeg, image/jpg" name="ingredientImage">
                                        <div class="form-text mt-2"> Allowed: PNG, JPG, JPEG (Max: 10MB) </div>

                                    </div>

                                </div>

                            </div>

                            <div class="col-md-8 ps-md-5">

                                <div class="row">

                                    <div class="col-12 mb-3">

                                        <label for="ingredientName" class="form-label fw-bold text-secondary"> Ingredient Name: </label>
                                        <input type="text" class="form-control" id="ingredientName" name="ingredientName" placeholder="Enter Full Ingredient Name" value="<?php echo htmlspecialchars($ingredientName); ?>" required>
                                    
                                    </div>

                                    <div class="col-md-6 mb-3">

                                        <label for="stockAmount" class="form-label fw-bold text-secondary"> Stock Amount: </label>
                                        
                                        <input type="number" step="1" class="form-control" id="stockAmount" name="stockAmount" placeholder="e.g. 100" value="<?php echo htmlspecialchars($ingredientAmount); ?>" required>
                                        
                                    </div>

                                    <div class="col-md-6 mb-3">

                                        <label for="unitOfMeasurement" class="form-label fw-bold text-secondary"> Unit of Measurement: </label>

                                        <input type="text" class="form-control" id="unitOfMeasurement" value="<?php echo htmlspecialchars($ingredientUnit); ?>" readonly disabled>

                                    </div>

                                    <div class="col-12 mb-3">

                                        <label for="ingredientDescription" class="form-label fw-bold text-secondary"> Ingredient Description: </label>
                                        <textarea class="form-control bg-light" id="ingredientDescription" name="ingredientDescription" rows="4" placeholder="Write a short description of the ingredient..."><?php echo htmlspecialchars($ingredientDescription); ?></textarea>
                                    
                                    </div>
                                
                                </div>

                                <div class="text-end mt-4 pt-3 border-top">

                                    <button type="submit" class="btn btn-warning px-5 fw-bold shadow-sm" name="submitEditIngredientDetails">
                                        <i class="bi bi-check-circle me-2"></i> Save Ingredient
                                    </button>

                                </div>
                            </div>

                        </form>
                    </div>
                </div>

            </div>
        </div>
    </section>

</main>