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
                                <i class="bi bi-card-list text-white fs-5"></i>
                            </div>

                            <div>
                                <h4 class="fw-bold mb-0"> <?php echo htmlspecialchars($pageTitles[$pageName]); ?> </h4>
                                <small class="text-muted"> List of added products. </small>
                            </div>

                        </div>
 

                        <div class="table-responsive">
                            <table class="table align-middle datatable userTable">

                                <thead>

                                    <tr>
                                        <th> Preview </th>
                                        <th> Product </th>
                                        <th> Category </th>
                                        <th> Price </th>
                                        <th> Sold </th>

                                        <?php if($userType === 'Admin'): ?>
                                        <th> Options </th>
                                        <?php endif; ?>
                                    </tr>

                                </thead>

                                <tbody>

                                    <?php
                                        $getProductsList = $conn->prepare("SELECT 
                                                                            pt.*,
                                                                            COALESCE(c.category_name, 'N/A') AS 'category_name'
                                                                        FROM products_table pt
                                                                        LEFT JOIN categories_table c
                                                                        ON pt.product_category = c.category_id 
                                                                        WHERE pt.is_available = 1
                                                                        ORDER BY pt.created_at DESC
                                                                        ");
                                        $getProductsList->execute();

                                        $productsQueryResult = $getProductsList->get_result();

                                        while($productData = $productsQueryResult->fetch_array()) {
                                            $productImage = $productData["feature_photo"];

                                            if(empty($productImage) || $productImage === null || !file_exists($productPictureFolderPath . $productImage)) {
                                                $productImage = "default-product-image.png";
                                            }
                                    ?>

                                        <tr>
                                            <td>
                                                <img src="<?php echo htmlspecialchars($productPictureFolderPath . $productImage); ?>" alt="Product Image" width="100" height="100">
                                            </td>

                                            <td class="fw-bold">
                                                <?php echo htmlspecialchars($productData["product_name"]); ?>
                                            </td>

                                            <td class="fw-bold">
                                                <?php echo htmlspecialchars($productData["category_name"]); ?>
                                            </td>

                                            <td>
                                                <?php echo htmlspecialchars("Php. " . amountFormatter($productData["product_price"])); ?>
                                            </td>

                                            <td>
                                                <?php echo htmlspecialchars($productData["product_solds"]); ?>
                                            </td>

                                            <?php if($userType === 'Admin'): ?>
                                            <td>
                                                <div class="d-flex justify-content-center gap-1">
                                                    
                                                    <a href="home.php?page=edit-product&product-id=<?php echo htmlspecialchars(base64_encode($productData["product_id"])); ?>" class="btn btn-sm btn-outline-primary" title="Edit Product">
                                                        <i class="bi bi-pencil-square"></i>
                                                    </a>

                                                    <form action="../process/admin/productManagement.php" method="POST" id="deleteProductForm">

                                                        <input type="hidden" name="deleteProduct" value="1">
                                                        <input type="hidden" name="productId" value="<?php echo htmlspecialchars(base64_encode($productData["product_id"])); ?>">
                                                        <input type="hidden" name="productName" value="<?php echo htmlspecialchars($productData["product_name"]); ?>">

                                                        <button
                                                            class="btn btn-outline-danger btn-sm"
                                                            type="submit"
                                                            onclick="confirmAction(
                                                                event,
                                                                this.form,
                                                                'deleteProductForm',
                                                                'Delete Product: <?php echo htmlspecialchars($productData['product_name']); ?>?',
                                                                'question',
                                                                'Are you sure you want to delete this product and it\'s data?',
                                                                'Delete Product',
                                                                '#dc3545'
                                                            )"
                                                            title="Delete Product">
                                                            <i class="bi bi-trash"></i>
                                                        </button>

                                                    </form>

    </td>
                                                <?php endif; ?>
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