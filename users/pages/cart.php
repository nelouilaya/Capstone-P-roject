<?php
include_once "../includes/users/titlepage.php";
?>

<section id="cart" class="p_3">
    <div class="container-xl">

        <?php
        $getCartProducts = $conn->prepare("
            SELECT 
                ct.*, pt.*,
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
            FROM carts_table ct
            LEFT JOIN products_table pt 
            ON ct.product_id = pt.product_id
            LEFT JOIN product_ingredients_table pi
            ON pt.product_id = pi.product_id
            LEFT JOIN ingredients_table i
            ON pi.ingredient_id = i.ingredient_id
            WHERE ct.added_by = ?
            GROUP BY ct.cart_id
            ORDER BY ct.date_added DESC
        ");
        $getCartProducts->bind_param("s", $username);
        $getCartProducts->execute();
        $cartProductsResult = $getCartProducts->get_result();

        if ($cartProductsResult->num_rows > 0):
        ?>

        <div class="cart_1 row">
            
            <div class="col-md-12">

                <form action="home.php?page=checkout" method="POST">
                    
                    <div class="table-responsive">

                        <table class="table align-middle" id="cartTable">

                            <thead>
                                <tr>
                                    <th> Select </th>
                                    <th class="fw-bold"> Product </th>
                                    <th class="fw-bold"> Quantity </th>
                                    <th class="fw-bold"> Price Each </th>
                                    <th class="fw-bold"> Total </th>
                                    <th class="fw-bold"> </th>
                                </tr>
                            </thead>

                            <tbody>

                                <?php
                                while ($cartData = $cartProductsResult->fetch_array()):
                                    $productImage = $cartData["feature_photo"];
                                    $productPrice = $cartData["product_price"];
                                    $totalPrice = $productPrice * $cartData["quantity"];
                                    $isAvailable = $cartData["availability_status"];

                                    if (empty($productImage) || $productImage === null || !file_exists($productPictureFolderPath . $productImage)) {
                                        $productImage = "default-product-image.png";
                                    }
                                ?>
                                <tr>
                                    <td>
                                        <?php if($isAvailable === 1) { ?>
                                            <input type="checkbox" name="selectedProducts[]" value="<?php echo htmlspecialchars($cartData["product_id"]); ?>" style="transform: scale(1.5);">
                                    
                                        <?php } else { ?>
                                            <p class="text-danger text-center mt-4" style="font-size: 13px;">
                                                Not Available
                                            </p>
                                        <?php } ?>
                                    </td>

                                    <td>
                                        <a href="home.php?page=menu-details&product-id=<?php echo htmlspecialchars(base64_encode($cartData["product_id"])); ?>">
                                            <img src="<?php echo htmlspecialchars($productPictureFolderPath . $productImage); ?>" alt="Product Image" class="float-start me-3" width="150" height="150">
                                            <h5 class="fs-6 mt-3"><?php echo htmlspecialchars($cartData["product_name"]); ?></h5>
                                            <p class="mb-0 text-muted"><?php echo htmlspecialchars($cartData["product_description"]); ?></p>
                                        </a>
                                    </td>
                                    <td>
                                        <input type="number" min="1" name="productQuantity[<?php echo htmlspecialchars($cartData["product_id"]); ?>]" value="<?php echo htmlspecialchars($cartData["quantity"]); ?>" class="form-control rounded-0" style="width:80px; height:54px;">
                                    </td>
                                    <td>
                                        <h6 class="mb-0">Php. <?php echo htmlspecialchars(amountFormatter($productPrice)); ?></h6>
                                    </td>
                                    <td>
                                        <h6 class="mb-0 fw-bold">Php. <?php echo htmlspecialchars(amountFormatter($totalPrice)); ?></h6>
                                    </td>
                                    <td>
                                        <a
                                            href="../process/users/orderManagement.php?removeProductFromCart=1&cartId=<?php echo htmlspecialchars(base64_encode($cartData["cart_id"])); ?>"
                                            class="btn btn-outline-danger btn-sm"
                                            onclick="confirmAction2(event, this, 'Remove Product?', 'question', 'Are you sure you want to remove this product from cart?', 'Remove Product', '#dc3545')"
                                            title="Remove Product"
                                        >
                                            <i class="bi bi-trash-fill"></i>
                                        </a>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
            </div>
        </div>

        <div class="cart_2 row mt-3">

            <div class="col-md-6">
                <div class="cart_2l"></div>
            </div>

            <div class="col-md-6">

                <div class="cart_2r">

                    <h6 class="mt-3">

                        Total Items:
                        <span class="pull-right" id="totalItems"> </span>

                    </h6>

                    <h4 class="mt-3">

                        Total:
                        <span class="pull-right" id="totalAmount"> </span>
                    </h4>

                    <hr>

                    <div class="cart_2ri row">
                        <div class="col-md-6">

                            <div class="cart_2ril">

                                <h6 class="mb-0 fw-bold mt-3">
                                    <a href="home.php?page=menu"> Browse more menu </a>
                                </h6>

                            </div>

                        </div>

                        <div class="col-md-6">

                            <div class="cart_2rir text-end">
                                
                                <h6 class="mb-0">
                                    <button class="button border border-0" name="submitCheckOutDetails">
                                        <i class="bi bi-arrow-right me-1"></i> Checkout
        </h6>

                            </div>

                        </div>

                    </div>

                    <hr class="mb-0">

                </div>

            </div>

        </div>

        </form>

        <?php else: ?>
            <!-- Cart is empty -->
            <div class="text-center py-5">
                <i class="bi bi-cart-x fs-1 text-muted mb-3"></i>
                <h5 class="text-muted">Your cart is empty</h5>
                <p class="text-muted">Add products to your cart to see them here.</p>
                <a href="home.php?page=menu" class="btn btn-outline-warning mt-2">Browse Products</a>
            </div>
        <?php endif; ?>

    </div>
</section>

<script>
    document.addEventListener("DOMContentLoaded", function() {

        const cartTable = document.querySelector("#cartTable");
        const totalItems = document.querySelector("#totalItems");
        const totalAmount = document.querySelector("#totalAmount");

        function displayTotalItems(totalSelectedItems) {
            return `${totalSelectedItems} ${parseInt(totalSelectedItems) > 1 ? "Items" : "Item"}`;
        }

        function formatPeso(amount) {
            return `Php. ${amount.toLocaleString('en-PH', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}`;
        }

        function updateTotals() {
            let subTotal = 0;
            let checkedItems = 0;

            cartTable.querySelectorAll("tbody tr").forEach(row => {
                const checkBox = row.querySelector("input[type='checkbox']");
                const quantityInput = row.querySelector("input[type='number']");
                const priceEach = row.querySelector('td:nth-child(4) h6');
                const totalPriceAmount = row.querySelector('td:nth-child(5) h6');

                if (quantityInput && priceEach && totalPriceAmount) {
                    const qty = parseInt(quantityInput.value) || 0;
                    const price = parseFloat(priceEach.textContent.replace("Php.", "").trim()) || 0;
                    const rowTotal = qty * price;

                    if (checkBox && checkBox.checked) {
                        totalPriceAmount.textContent = formatPeso(rowTotal);
                        subTotal += rowTotal;
                        checkedItems += qty;
                    } else {
                        totalPriceAmount.textContent = formatPeso(rowTotal);
                    }
                }
            });

            totalAmount.textContent = formatPeso(subTotal);
            totalItems.textContent = displayTotalItems(checkedItems);
        }

        // Listen for quantity changes
        cartTable.querySelectorAll("input[type='number']").forEach(input => {
            input.addEventListener("input", updateTotals);
        });

        // Listen for checkbox changes
        cartTable.querySelectorAll("input[type='checkbox']").forEach(cb => {
            cb.addEventListener("change", updateTotals);
        });

        // Initialize totals on page load
        updateTotals();
    });
</script>