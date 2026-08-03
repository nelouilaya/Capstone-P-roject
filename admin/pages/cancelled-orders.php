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
                                <i class="bi bi-x-lg text-white fs-5"></i>
                            </div>

                            <div>
                                <h4 class="fw-bold mb-0"> <?php echo htmlspecialchars($pageTitles[$pageName]); ?> </h4>
                                <small class="text-muted"> List of cancelled orders. </small>
                            </div>

                        </div>


                        <div class="table-responsive">
                            <table class="table align-middle dataTable userTable">
                                <thead>
                                    <tr>
                                        <th> Order </th>
                                        <th> Date Cancelled </th>
                                        <th> Status </th>
                                        <th> Reason </th>
                                        <th> Details </th>
                                    </tr>
                                </thead>

                                <tbody>

                                    <?php
                                    $getCancelledOrders = $conn->prepare("SELECT 
                                                                                CONCAT(u.first_name, ' ', u.last_name) AS 'user',
                                                                                ot.*,
                                                                                at.*,
                                                                                co.*
                                                                            FROM orders_table ot
                                                                            LEFT JOIN address_table at
                                                                            ON ot.delivery_address = at.address_id 
                                                                            LEFT JOIN cancelled_orders_table co
                                                                            ON ot.order_id = co.order_id
                                                                            LEFT JOIN users_table u
                                                                            ON ot.ordered_by = u.username
                                                                            WHERE ot.order_status = 'Cancelled'
                                                                            ORDER BY co.cancelled_at DESC");
                                    $getCancelledOrders->execute();

                                    $cancelledOrdersQueryResult = $getCancelledOrders->get_result();

                                    if ($cancelledOrdersQueryResult->num_rows > 0) {
                                        while ($orderData = $cancelledOrdersQueryResult->fetch_array()) {
                                            $orderId = htmlspecialchars($orderData["order_id"]);
                                            $displayDeliveryAddress = htmlspecialchars($orderData["street"] . ", " . $orderData["barangay"] . ", " . $orderData["city_municipality"] . ", " . $orderData["province"]);
                                            $phoneNumber = htmlspecialchars($orderData["phone_number"]);
                                            $landmark = htmlspecialchars($orderData["landmark"] ? $orderData["landmark"] : "N/A");
                                    ?>
                                            <tr>
                                                <td class="fw-bold">
                                                    <?php echo htmlspecialchars($orderId); ?>
                                                </td>

                                                <td>
                                                    <?php echo htmlspecialchars(formatTimestamp($orderData["cancelled_at"])); ?>
                                                </td>

                                                <td>
                                                    <span class="w-75 p-2 border rounded-pill badge <?php echo htmlspecialchars(statusBackgroundColor($orderData["order_status"])); ?>">
                                                        <?php echo htmlspecialchars($orderData["order_status"]); ?>
                                                    </span>
                                                </td>

                                                <td>
                                                    <?php echo htmlspecialchars($orderData["cancel_reason"]); ?>
                                                </td>

                                                <td>

                                                    <a href="#" class="btn btn-sm btn-outline-primary"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#view-cancelled-order-<?php echo $orderId; ?>" title="View Order Details">
                                                        <i class="bi bi-list-ul"></i>
                                                    </a>
                        </div>
                        </td>
                        </tr>

                        <!-- Order Details -->
                        <div class="modal fade" id="view-cancelled-order-<?php echo $orderId; ?>" tabindex="-1" aria-labelledby="OrderDetailsModalLabel" aria-hidden="true">
                            <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
                                <div class="modal-content border-0 rounded-4 shadow-lg">

                                    <!-- Modal Header -->
                                    <div class="modal-header bg-danger text-white rounded-top-4">
                                        <h5 class="modal-title" id="OrderDetailsModalLabel"> Cancelled Order: <?php echo $orderId; ?> </h5>
                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                    </div>

                                    <!-- Modal Body -->
                                    <div class="modal-body p-4">

                                        <!-- Customer Info Card -->
                                        <div class="card mb-4 shadow-sm">
                                            <div class="card-header bg-light fw-bold mb-3"> Delivery Address </div>
                                            <div class="card-body">
                                                <p class="mb-1"><?php echo $orderData["user"]; ?></p>
                                                <p class="mb-1"><?php echo $displayDeliveryAddress; ?></p>
                                                <p class="mb-0">
                                                    <?php echo $phoneNumber; ?> |
                                                    <span class="text-muted"> Landmark: <?php echo $landmark; ?> </span>
                                                </p>
                                            </div>
                                        </div>

                                        <!-- Ordered Items -->
                                        <div class="card mb-4 shadow-sm">
                                            <div class="card-header bg-light fw-bold mb-3"> Ordered Items </div>
                                            <ul class="list-group list-group-flush">
                                                <?php
                                                $totalItemQuantity = 0;
                                                $getOrderedItems = $conn->prepare("SELECT 
                                                                                                                oit.*,
                                                                                                                pt.* 
                                                                                                                FROM ordered_items_table oit
                                                                                                                LEFT JOIN products_table pt
                                                                                                                ON oit.product_id = pt.product_id
                                                                                                                WHERE oit.order_id = ?
                                                                                                                ORDER BY oit.total_price DESC");
                                                $getOrderedItems->bind_param("s", $orderId);
                                                $getOrderedItems->execute();
                                                $orderedOItemsResult = $getOrderedItems->get_result();

                                                while ($orderItemData = $orderedOItemsResult->fetch_array()) {
                                                    $productImage = $orderItemData["feature_photo"] ?? "default-product-image.png";
                                                    $totalItemQuantity += $orderItemData["quantity"];
                                                ?>
                                                    <li class="list-group-item d-flex align-items-center justify-content-between hover-shadow py-3">
                                                        <div class="d-flex align-items-center gap-3">
                                                            <img src="<?php echo htmlspecialchars($productPictureFolderPath . $productImage); ?>" alt="Product Image" class="rounded" width="80" height="80">
                                                            <div>
                                                                <div class="fw-bold"><?php echo htmlspecialchars($orderItemData["product_name"]); ?> x <?php echo $orderItemData["quantity"]; ?></div>
                                                                <small class="text-muted">Php. <?php echo htmlspecialchars(amountFormatter($orderItemData["price_each"])); ?> each</small>
                                                            </div>
                                                        </div>
                                                        <span class="fw-bold">Php. <?php echo htmlspecialchars(amountFormatter($orderItemData["total_price"])); ?></span>
                                                    </li>
                                                <?php } ?>
                                            </ul>
                                        </div>

                                        <!-- Notes -->
                                        <div class="card mb-4 shadow-sm">
                                            <div class="card-header bg-light fw-bold mb-3"> Notes </div>
                                            <div class="card-body">
                                                <p class="mb-0 text-muted"> <?php echo htmlspecialchars($orderData["notes"] ? $orderData["notes"] : "N/A"); ?> </p>
                                            </div>
                                        </div>

                                        <!-- Order Summary -->
                                        <div class="d-flex justify-content-between align-items-center border-top pt-3 mt-3 mb-2">
                                            <span class="fw-bold"> Total Items: </span>
                                            <span class="fw-bold"> <?php echo htmlspecialchars($totalItemQuantity . " " . ($totalItemQuantity > 1 ? "Items" : "Item")); ?> </span>
                                        </div>

                                        <div class="d-flex justify-content-between align-items-center border-top pt-2">
                                            <span class="fw-bold"> Amount to Pay: </span>
                                            <span class="fw-bold"> Php. <?php echo htmlspecialchars($orderData["total_price"]); ?> </span>
                                        </div>

                                    </div>

                                    <!-- Modal Footer -->
                                    <div class="modal-footer border-0 pt-3 justify-content-end">
                                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>
                                    </div>

                                </div>

                            </div>

                        </div>

                <?php
                                        }
                                    }
                ?>


                </tbody>

                </table>
                    </div>

                </div>

            </div>

        </div>


    </section>

</div>
