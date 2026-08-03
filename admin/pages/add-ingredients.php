<?php
    checkAccess($userType);
?>

<main class="id" id="main">

    <?php
        include_once "../includes/admin/titlepage.php";
    ?>

    <section class="section">
        <div class="row">
            <div class="col-lg-12">

                <div class="card shadow-sm border-0">
                    <div class="card-body p-4">

                        <div class="d-flex align-items-center mb-3">
                            <div class="bg-warning rounded-circle me-3 d-flex align-items-center justify-content-center shadow-sm" style="width: 40px; height: 40px;">
                                <i class="bi bi-plus-lg text-white fs-5"></i>
                            </div>

                            <div>
                                <h4 class="fw-bold mb-0"> Add New Ingredient </h4>
                                <small class="text-muted"> Register a new raw material or supply for your kitchen inventory. </small>
                            </div>

                        </div>
 
                        <p class="text-muted small"> Fill in the information below to add a new ingredient. </p>

                        <hr class="text-secondary opacity-25">

                        <form class="row g-4" action="../process/admin/productManagement.php" method="POST" enctype="multipart/form-data" autocomplete="off">

                            <div class="col-md-4 border-end">

                                <div class="p-3">

                                    <label class="form-label fw-bold d-block mb-3 text-secondary"> Ingredient Image: </label>

                                    <div class="position-relative mb-3 group">

                                        <div class="d-flex align-items-center justify-content-center bg-light border border-2 border-dashed rounded-3" style="width: 100%; height: 300px; overflow: hidden; transition: all 0.3s ease;" id="drop-zone">

                                            <img id="imagePreview"
                                                src="<?php echo htmlspecialchars($productPictureFolderPath . 'default-product-image.png'); ?>"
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
                                        <input type="text" class="form-control" id="ingredientName" name="ingredientName" placeholder="Enter Full Ingredient Name" required>
                                    
                                    </div>

                                    <div class="col-md-6 mb-3">

                                        <label for="stockAmount" class="form-label fw-bold text-secondary"> Stock Amount: </label>
                                        
                                        <input type="number" step="1" class="form-control" id="stockAmount" name="stockAmount" placeholder="e.g. 100" required>
                                        
                                    </div>

                                    <div class="col-md-6 mb-3">

                                        <label for="unitOfMeasurement" class="form-label fw-bold text-secondary"> Unit of Measurement: </label>

                                        <select class="form-select bg-light" id="unitOfMeasurement" name="unitOfMeasurement" required>

                                            <option selected disabled value=""> Select Unit of Measurement </option>
                                            <option value="g"> g (Grams) </option>
                                            <option value="ml"> ml (Milliliters) </option>
                                            <option value="pcs"> pcs (Pieces) </option>

                                        </select>
                                    </div>

                                    <div class="col-12 mb-3">

                                        <label for="ingredientDescription" class="form-label fw-bold text-secondary"> Ingredient Description: </label>
                                        <textarea class="form-control bg-light" id="ingredientDescription" name="ingredientDescription" rows="4" placeholder="Write a short description of the ingredient..."></textarea>
                                    
                                    </div>
                                
                                </div>

                                <div class="text-end mt-4 pt-3 border-top">

                                    <button type="reset" class="btn btn-light px-4 me-2"> Clear Form </button>

                                    <button type="submit" class="btn btn-warning px-5 fw-bold shadow-sm" name="submitIngredientDetails">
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