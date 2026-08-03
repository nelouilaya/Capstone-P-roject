<?php
    checkAccess($userType);
    
    $categoryId = htmlspecialchars(base64_decode($_GET["category-id"]));

    try {
        $validateCategory = $conn->prepare("SELECT * FROM categories_table WHERE category_id = ? LIMIT 1");
        $validateCategory->bind_param("i", $categoryId);
        $validateCategory->execute();

        $categoriesQueryResult = $validateCategory->get_result();

        if($categoriesQueryResult->num_rows === 1) {
            $categoryData = $categoriesQueryResult->fetch_object();

            $categoryName = $categoryData->category_name;
            $categoryDescription = $categoryData->category_description;
            $categoryImage = $categoryData->feature_photo;

            if(empty($categoryImage) || $categoryImage === null || !file_exists($categoryPictureFolderPath . $categoryImage)) {
                $categoryImage = "default-category-image.png";
            }
        }

        else {
            notification("error", "Invalid Category", "Invalid category! Please try again.");
            header("Location: home.php?page=categories");
            exit();
        }
    }

    catch(mysqli_sql_exception $e) {
        notification("error", "Invalid Category", "Something went wrong! Please try again.");
        header("Location: home.php?page=categories");
        exit();
    }
?>

<main class="id" id="main">

    <div class="pagetitle">

        <h1> <?php echo htmlspecialchars($pageTitles[$pageName]); ?> </h1>
        <nav>

            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="home.php?page=dashboard"> Home </a></li>
                <li class="breadcrumb-item"><a href="home.php?page=categories"> Categories </a></li>
                <li class="breadcrumb-item active"> <?php echo htmlspecialchars($pageTitles[$pageName]. ": " . $categoryName); ?> </li>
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
                                <h4 class="fw-bold mb-0"> Edit Category: <?php echo htmlspecialchars($categoryName); ?> </h4>
                            </div>

                        </div>
 
                        <p class="text-muted small"> Fill the changes you want to your category. </p>

                        <hr class="text-secondary opacity-25">

                        <form class="row g-4" action="../process/admin/productManagement.php" method="POST" enctype="multipart/form-data" autocomplete="off">

                            <input type="hidden" name="categoryId" value="<?php echo htmlspecialchars(base64_encode($categoryId)); ?>">
                            
                            <div class="col-md-4 border-end">
                                <div class="p-3">
                                    <label class="form-label fw-bold d-block mb-3"> Category Feature Image: </label>

                                    <div class="position-relative mb-3 group">

                                        <div class="d-flex align-items-center justify-content-center bg-light border border-2 border-dashed rounded-3" style="width: 100%; height: 300px; overflow: hidden; transition: all 0.3s ease;" id="drop-zone">

                                            <img id="imagePreview"
                                                src="<?php echo htmlspecialchars($categoryPictureFolderPath . $categoryImage); ?>"
                                                alt="Product Preview"
                                                style="width: 100%; height: 100%;">
                                        </div>

                                    </div>

                                    <div class="text-center">

                                        <label for="imageInput" class="btn btn-outline-dark btn-sm rounded-pill px-4">
                                            <i class="bi bi-upload me-2"></i> Choose Photo
                                        </label>

                                        <input class="d-none" type="file" id="imageInput" accept="image/png, image/jpeg, image/jpg" name="categoryImage">
                                        <div class="form-text mt-2"> Allowed: PNG, JPG, JPEG (Max: 10MB) </div>

                                    </div>

                                </div>

                            </div>

                            <div class="col-md-8 ps-md-5">

                                <div class="row">     

                                    <div class="col-12 mb-3">

                                        <label for="categoryName" class="form-label fw-bold text-secondary"> Category Name: </label>
                                        <input type="text" class="form-control" id="categoryName" name="categoryName" placeholder="Enter Full Category Name" value="<?php echo htmlspecialchars($categoryName); ?>" required>
                                    
                                    </div>

                                    <div class="col-12 mb-3">

                                        <label for="categoryDescription" class="form-label fw-bold text-secondary"> Category Description: </label>
                                        <textarea class="form-control bg-light" id="categoryDescription" name="categoryDescription" rows="4" placeholder="Write a short description of the category..."><?php echo htmlspecialchars($categoryDescription); ?></textarea>
                                    
                                    </div>
                                
                                </div>

                                <div class="text-end mt-4 pt-3 border-top">

                                    <button type="submit" class="btn btn-warning px-5 fw-bold shadow-sm" name="submitCategoryEditDetails">
                                        <i class="bi bi-check-circle me-2"></i> Save Category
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