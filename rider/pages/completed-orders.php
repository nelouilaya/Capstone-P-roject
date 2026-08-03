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
                                <i class="bi bi-check-lg text-white fs-5"></i>
                            </div>

                            <div>
                                <h4 class="fw-bold mb-0"> <?php echo htmlspecialchars($pageTitles[$pageName]); ?> </h4>
                                <small class="text-muted"> List of completed orders. </small>
                            </div>

                        </div>

                        <div class="table-responsive">
                            <table class="table align-middle datatable userTable">
                                <thead>
                                    <tr>
                                        <th> Order </th>
                                        <th> Delivered_at </th>
                                        <th> Status </th>
                                        <th> Total </th>
                                        <th> Details </th>
                                    </tr>
                                </thead>

                                <tbody>

                                    <?php
                                    $getCompletedOrders = $conn->prepare("SELECT 
                                                                                CONCAT(u.first_name, ' ', u.last_name) AS 'user',
                                                                                ot.*,
                                                                                at.* 
                                                                            FROM orders_table ot
                                                                            LEFT JOIN address_table at
                                                                            ON ot.delivery_address = at.address_id
                                                                            LEFT JOIN users_table u
                                                                            ON ot.ordered_by = u.username 
                                                                            WHERE ot.order_status = 'Delivered' AND ot.delivered_by = ?
                                                                            ORDER BY ot.ordered_at DESC");
                                    $getCompletedOrders->bind_param("s", $loggedInUser);
                                    $getCompletedOrders->execute();

                                    $completedOrdersQueryResult = $getCompletedOrders->get_result();

                                    if ($completedOrdersQueryResult->num_rows > 0) {
                                        while ($orderData = $completedOrdersQueryResult->fetch_array()) {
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
                                                    <?php echo htmlspecialchars(formatTimestamp($orderData["delivered_at"])); ?>
                                                </td>

                                                <td>
                                                    <span class="w-75 p-2 border rounded-pill badge <?php echo htmlspecialchars(statusBackgroundColor($orderData["order_status"])); ?>">
                                                        <?php echo htmlspecialchars($orderData["order_status"]); ?>
                                                    </span>
                                                </td>

                                                <td class="fw-bold">
                                                    Php. <?php echo htmlspecialchars(amountFormatter($orderData["total_price"])); ?>
                                                </td>

                                                <td>
                                                    <div>

                                                        <a href="#" class="btn btn-sm btn-outline-primary"
                                                            data-bs-toggle="modal"
                                                            data-bs-target="#view-completed-order-<?php echo $orderId; ?>" title="View Order Details">
                                                            <i class="bi bi-list-ul"></i>
                                                        </a>

                                                    </div>
                                                </td>
                                            </tr>

                                            <!-- Order Details -->
                                            <div class="modal fade" id="view-completed-order-<?php echo $orderId; ?>" tabindex="-1" aria-labelledby="OrderDetailsModalLabel" aria-hidden="true">
                                                <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
                                                    <div class="modal-content border-0 rounded-4 shadow-lg">

                                                        <!-- Modal Header -->
                                                        <div class="modal-header bg-warning text-white rounded-top-4">
                                                            <h5 class="modal-title" id="OrderDetailsModalLabel"> Order #: <?php echo $orderId; ?> </h5>
                                                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                                        </div>

                                                        <!-- Modal Body -->
                                                        <div class="modal-body p-4">

                                                            <!-- Customer Info Card -->
                                                            <div class="card mb-4 shadow-sm">
                                                                <div class="card-header bg-light fw-bold mb-3">Delivery Address</div>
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

                                                            <!-- Order Status Tracker -->
                                                            <div class="mb-4">
                                                                <h6 class="fw-bold mb-3"> Order Status </h6>
                                                                <div class="d-flex justify-content-between align-items-center position-relative flex-wrap px-2">

                                                                    <?php
                                                                    $currentStatus = $orderData['order_status'];
                                                                    $steps = [
                                                                        "Order Placed" => "Pending",
                                                                        "Confirmed Order" => "Confirmed Order",
                                                                        "Preparing Order" => "Preparing Order",
                                                                        "Out for Delivery" => "Out for Delivery",
                                                                        "Delivered" => "Delivered",
                                                                    ];
                                                                    $orderPriority = ["Pending", "Confirmed Order", "Preparing Order", "Out for Delivery", "Delivered"];
                                                                    $currentIndex = array_search($currentStatus, $orderPriority);
                                                                    $stepCount = count($steps);
                                                                    $i = 0;

                                                                    foreach ($steps as $stepName => $stepStatus):
                                                                        $isLast = ($i === $stepCount - 1);
                                                                        $isActive = array_search($stepStatus, $orderPriority) <= $currentIndex;
                                                                        $iconColor = $isActive ? "text-success" : "text-secondary";
                                                                        $lineColor = (!$isLast && array_search($stepStatus, $orderPriority) < $currentIndex) ? "#198754" : "#ddd";
                                                                    ?>
                                                                        <div class="text-center flex-fill position-relative px-1">
                                                                            <i class="bi <?php
                                                                                            switch ($stepStatus) {
                                                                                                case "Pending":
                                                                                                    echo "bi-cart-check-fill";
                                                                                                    break;
                                                                                                case "Confirmed Order":
                                                                                                    echo "bi-check-circle";
                                                                                                    break;
                                                                                                case "Preparing Order":
                                                                                                    echo "bi-clock-history";
                                                                                                    break;
                                                                                                case "Out for Delivery":
                                                                                                    echo "bi-truck";
                                                                                                    break;
                                                                                                case "Delivered":
                                                                                                    echo "bi-check-circle";
                                                                                                    break;
                                                                                            }
                                                                                            ?> <?php echo $iconColor; ?> fs-3 mb-1"></i>
                                                                            <p class="small mb-0"><?php echo $stepName; ?></p>

                                                                            <?php if (!$isLast): ?>
                                                                                <div class="position-absolute top-50 start-100 translate-middle" style="width: 60px; height: 4px; background-color: <?php echo $lineColor; ?>;"></div>
                                                                            <?php endif; ?>
                                                                        </div>
                                                                    <?php $i++;
                                                                    endforeach; ?>
                                                                </div>
                                                            </div>

                                                            <!-- Rider Info -->
                                                            <?php if ($orderData["delivered_by"] !== null):
                                                                $getRiderData = $conn->prepare("SELECT * FROM users_table WHERE username = ?");
                                                                $getRiderData->bind_param("s", $orderData["delivered_by"]);
                                                                $getRiderData->execute();
                                                                $riderQueryResult = $getRiderData->get_result();

                                                                while ($riderData = $riderQueryResult->fetch_object()):
                                                                    $riderImage = $riderData->profile_picture;
                                                                    if (empty($riderImage) || !file_exists($productPictureFolderPath . $riderImage)) {
                                                                        $riderImage = "default-profile-image.png";
                                                                    }
                                                            ?>
                                                                    <div class="card mb-4 shadow-sm">
                                                                        <div class="card-header bg-light fw-bold mb-3"> Rider Information </div>
                                                                        <div class="card-body d-flex align-items-center gap-3">
                                                                            <img src="<?php echo htmlspecialchars($profilePictureFolderPath . $riderImage); ?>" alt="Rider Image" class="rounded-circle" width="60" height="60">
                                                                            <div>
                                                                                <div class="fw-bold"><?php echo htmlspecialchars($riderData->first_name . " " . $riderData->last_name); ?> </div>
                                                                                <small class="text-muted"> Contact: <?php echo htmlspecialchars($riderData->main_phone_number); ?> </small><br>
                                                                                <small class="text-muted"> Transport: <?php echo htmlspecialchars($orderData["transportation_type"]); ?> </small>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                            <?php endwhile;
                                                            endif; ?>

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

        </div>

    </section>

</div>