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
                                <h4 class="fw-bold mb-0"> Add New Product </h4>
                                <small class="text-muted"> Add a new product to sell in your restaurant. </small>
                            </div>

                        </div>
 
                        <p class="text-muted small">Fill in the information below to add a new product. </p>

                        <hr class="text-secondary opacity-25">

                        <form class="row g-4" action="../process/admin/productManagement.php" method="POST" enctype="multipart/form-data" autocomplete="off">

                            <div class="col-md-4 border-end">
                                <div class="p-3">
                                    <label class="form-label fw-bold d-block mb-3"> Product Image: </label>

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

                                        <input class="d-none" type="file" id="imageInput" accept="image/png, image/jpeg, image/jpg" name="productImage">
                                        <div class="form-text mt-2"> Allowed: PNG, JPG, JPEG (Max: 10MB) </div>

                                    </div>

                                </div>

                            </div>

                            <div class="col-md-8 ps-md-5">

                                <div class="row">

                                    <div class="col-md-6 mb-3">

                                        <label for="productCode" class="form-label fw-bold text-secondary"> Product Code: </label>
                                        
                                        <input type="text" class="form-control" id="productCode" name="productCode" placeholder="e.g. PM 1" required>
                                        
                                    </div>

                                    <div class="col-md-6 mb-3">

                                        <label for="productCategory" class="form-label fw-bold text-secondary"> Product Category: </label>

                                        <select class="form-select bg-light" id="productCategory" name="productCategory">

                                            <option selected disabled value=""> Select Product Category </option>
                                            <?php
                                                $getCategories = $conn->prepare("SELECT * FROM categories_table WHERE is_available = 1 ORDER BY created_at DESC");
                                                $getCategories->execute();

                                                $queryResult = $getCategories->get_result();

                                                while($categoryData = $queryResult->fetch_array()) {
                                            ?>
                                                <option value="<?php echo htmlspecialchars($categoryData["category_id"]); ?>"> <?php echo htmlspecialchars($categoryData["category_name"]); ?> </option>
                                            <?php
                                                }
                                            ?>
                                            <option value=""> N/A </option>

                                        </select>
                                    </div>

                                    <div class="col-12 mb-3">

                                        <label for="productName" class="form-label fw-bold text-secondary"> Product Name: </label>
                                        <input type="text" class="form-control" id="productName" name="productName" placeholder="Enter Full Product Name" required>
                                    
                                    </div>

                                    <div class="mb-3">

                                        <label for="productPrice" class="form-label fw-bold"> Product Price (Php): </label>
                                   
                                        <input type="number"
                                            class="form-control"
                                            id="productPrice"
                                            name="productPrice"
                                            placeholder="0.00"
                                            step="0.01"
                                            required>
                                        
                                    </div>

                                    <div class="col-12 mb-3">

                                        <label for="productDescription" class="form-label fw-bold text-secondary"> Product Description: </label>
                                        <textarea class="form-control bg-light" id="productDescription" name="productDescription" rows="4" placeholder="Write a short description of the product..."></textarea>
                                    
                                    </div>
                                
                                </div>

                                <div class="text-end mt-4 pt-3 border-top">

                                    <button type="reset" class="btn btn-light px-4 me-2"> Clear Form </button>

                                    <button type="submit" class="btn btn-warning px-5 fw-bold shadow-sm" name="submitProductDetails">
                                        <i class="bi bi-check-circle me-2"></i> Save Product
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