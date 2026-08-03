<div class="main" id="main">
    <?php
        include_once "../includes/admin/titlepage.php";
    ?>

    <section class="section">

        <div class="row">
            
            <div class="col-lg-12">

                <div class="card shadow-sm border-0 mb-4">

                    <div class="card-body p-4">

                        <div class="d-flex align-items-center mb-3">
                            <div class="bg-warning rounded-circle me-3 d-flex align-items-center justify-content-center shadow-sm" style="width: 40px; height: 40px;">
                                <i class="bi bi-folder2-open text-white fs-5"></i>
                            </div>

                            <div>
                                <h4 class="fw-bold mb-0"> <?php echo htmlspecialchars($pageTitles[$pageName]); ?> </h4>
                                <small class="text-muted"> List of added categories. </small>
                            </div>

                        </div>
 

                        <div class="table-responsive">
                            <table class="table align-middle datatable userTable">

                                <thead>

                                    <tr>
                                        <th> Preview </th>
                                        <th> Category </th>
                                        <th> Description </th>
                                        
                                        <?php if($userType === 'Admin'): ?>
                                        <th> Options </th>
                                        <?php endif; ?>
                                    </tr>

                                </thead>

                                <tbody>

                                    <?php
                                        $getCategoriesList = $conn->prepare("SELECT 
                                                                            *
                                                                        FROM categories_table
                                                                        WHERE is_available = 1
                                                                        ORDER BY created_at DESC
                                                                        ");
                                        $getCategoriesList->execute();

                                        $categoriesQueryResult = $getCategoriesList->get_result();

                                        while($categoryData = $categoriesQueryResult->fetch_array()) {
                                            $categoryImage = $categoryData["feature_photo"];

                                            if(empty($categoryImage) || $categoryImage === null || !file_exists($categoryPictureFolderPath . $categoryImage)) {
                                                $categoryImage = "default-category-image.png";
                                            }
                                    ?>

                                        <tr>
                                            <td>
                                                <img src="<?php echo htmlspecialchars($categoryPictureFolderPath . $categoryImage); ?>" alt="Category Image" width="100" height="100">
                                            </td>

                                            <td class="fw-bold">
                                                <?php echo htmlspecialchars($categoryData["category_name"]); ?>
                                            </td>

                                            <td class="fw-bold">
                                                <?php echo htmlspecialchars($categoryData["category_description"]); ?>
                                            </td>

                                            <?php if($userType === 'Admin'): ?>
                                            <td>
                                                <div class="d-flex justify-content-center gap-1">
                                                    
                                                    <a href="home.php?page=edit-category&category-id=<?php echo htmlspecialchars(base64_encode($categoryData["category_id"])); ?>" class="btn btn-sm btn-outline-primary" title="Edit Category">
                                                        <i class="bi bi-pencil-square"></i>
                                                    </a>

                                                    <form action="../process/admin/productManagement.php" method="POST" id="deleteCategoryForm">

                                                        <input type="hidden" name="deleteCategory" value="1">
                                                        <input type="hidden" name="categoryId" value="<?php echo htmlspecialchars(base64_encode($categoryData["category_id"])); ?>">
                                                        <input type="hidden" name="categoryName" value="<?php echo htmlspecialchars($categoryData["category_name"]); ?>">

                                                        <button
                                                            class="btn btn-outline-danger btn-sm"
                                                            type="submit"
                                                            onclick="confirmAction(
                                                                event,
                                                                this.form,
                                                                'deleteCategoryForm',
                                                                'Delete Category: <?php echo htmlspecialchars($categoryData['category_name']); ?>?',
                                                                'question',
                                                                'Are you sure you want to delete this category and it\'s data?',
                                                                'Delete Product',
                                                                '#dc3545'
                                                            )"
                                                            title="Delete Category">
                                                            <i class="bi bi-trash"></i>
                                                        </button>

                                                    </form>

                                                </div>
                                            </td>
                                            <?php endif;?>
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

        </div>

    </section>

</div>