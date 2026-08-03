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
                                <i class="bi bi-basket3 text-white fs-5"></i>
                            </div>

                            <div>
                                <h4 class="fw-bold mb-0"> <?php echo htmlspecialchars($pageTitles[$pageName]); ?> </h4>
                                <small class="text-muted"> List of added ingredients. </small>
                            </div>

                        </div>
 

                        <div class="table-responsive">
                            <table class="table align-middle datatable userTable">

                                <thead>

                                    <tr>
                                        <th> Preview </th>
                                        <th> Ingredient </th>
                                        <th> Description </th>
                                        <th> Stock </th>

                                        <?php if($userType === 'Admin'): ?>
                                        <th> Options </th>
                                        <?php endif; ?>
                                    </tr>

                                </thead>

                                <tbody>

                                    <?php
                                        $getIngredientsList = $conn->prepare("SELECT 
                                                                            *
                                                                        FROM ingredients_table
                                                                        ORDER BY created_at DESC
                                                                        ");
                                        $getIngredientsList->execute();

                                        $ingredientsQueryResult = $getIngredientsList->get_result();

                                        while($ingredientData = $ingredientsQueryResult->fetch_array()) {
                                            $ingredientImage = $ingredientData["feature_photo"];

                                            if(empty($ingredientImage) || $ingredientImage === null || !file_exists($ingredientsPictureFolderPath . $ingredientImage)) {
                                                $ingredientImage = "default-ingredient-image.png";
                                            }
                                    ?>

                                        <tr>
                                            <td>
                                                <img src="<?php echo htmlspecialchars($ingredientsPictureFolderPath . $ingredientImage); ?>" alt="Ingredient Image" width="100" height="100">
                                            </td>

                                            <td class="fw-bold">
                                                <?php echo htmlspecialchars($ingredientData["ingredient_name"]); ?>
                                            </td>

                                            <td>
                                                <?php echo htmlspecialchars(shortenText($ingredientData["ingredient_description"], 75)); ?>
                                            </td>

                                            <td class="fw-bold">
                                                <?php echo htmlspecialchars(convertUnit($ingredientData["amount"], $ingredientData["unit"])); ?>
                                            </td>

                                            <?php if($userType === 'Admin'): ?>
                                            <td>
                                                <div class="d-flex justify-content-center gap-1">

                                                    <a href="home.php?page=edit-ingredient&ingredient-id=<?php echo htmlspecialchars(base64_encode($ingredientData["ingredient_id"])); ?>" class="btn btn-sm btn-outline-primary" title="Edit Ingredient">
                                                        <i class="bi bi-pencil-square"></i>
                                                    </a>

                                                    <form action="../process/admin/productManagement.php" method="POST" id="deleteIngredientForm">

                                                        <input type="hidden" name="deleteIngredient" value="1">
                                                        <input type="hidden" name="ingredientId" value="<?php echo htmlspecialchars(base64_encode($ingredientData["ingredient_id"])); ?>">
                                                        <input type="hidden" name="ingredientName" value="<?php echo htmlspecialchars($ingredientData["ingredient_name"]); ?>">

                                                        <button
                                                            class="btn btn-outline-danger btn-sm"
                                                            type="submit"
                                                            onclick="confirmAction(
                                                                event,
                                                                this.form,
                                                                'deleteIngredientForm',
                                                                'Delete Ingredient: <?php echo htmlspecialchars($ingredientData['ingredient_name']); ?>?',
                                                                'question',
                                                                'Are you sure you want to delete this ingredient and it\'s data?',
                                                                'Delete Ingredient',
                                                                '#dc3545'
                                                            )"
                                                            title="Delete Ingredient">
                                                            <i class="bi bi-trash"></i>
                                                        </button>

                                                    </form>
                                                </div>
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