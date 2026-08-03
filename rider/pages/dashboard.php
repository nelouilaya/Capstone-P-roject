<main id="main" class="main">

    <?php
    include_once "../includes/admin/titlepage.php";
    ?>

    <section class="section dashboard">
        <div class="row">

            <div class="col-lg-8">

                <div class="row">

                    <div class="col-xxl-12 col-md-12">

                        <div class="card info-card sales-card">

                            <div class="card-body">
                                <h5 class="card-title"> Delivered Orders <span>| Today </span></h5>

                                <div class="d-flex align-items-center">
                                    <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                                        <i class="bi bi-check-lg"></i>
                                    </div>
                                    <div class="ps-3">
                                        <h6>
                                            <?php echo htmlspecialchars($deliveredOrders); ?>
                                        </h6>

                                        <span class="text-muted small pt-2 ps-1">
                                            Delivered Orders Today
                                        </span>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>

                    <?php if($activeOrders > 0): ?>

                    <!-- Orders -->
                    <div class="col-lg-12">

                        <div class="card shadow-sm border-0 mb-4">

                            <div class="card-body p-4">

                                <div class="d-flex align-items-center mb-3">
                                    <div class="bg-warning rounded-circle me-3 d-flex align-items-center justify-content-center shadow-sm" style="width: 40px; height: 40px;">
                                        <i class="bi bi-clock-history text-white fs-5"></i>
                                    </div>

                                    <div>
                                        <h4 class="fw-bold mb-0"> Active Orders </h4>
                                        <small class="text-muted"> List of active orders. </small>
                                    </div>

                                </div>

                                <div class="row g-4">

                                    <?php
                                    $showCurrentOrders = $conn->prepare("
                                              SELECT 
                                                  ot.order_id,
                                                  ot.ordered_at,
                                                  ot.order_status,
                                                  ot.total_price,
                                                  COALESCE(SUM(oit.quantity), 0) AS total_items
                                              FROM orders_table ot
                                              LEFT JOIN ordered_items_table oit
                                                  ON ot.order_id = oit.order_id
                                              WHERE ot.order_status NOT IN('Delivered', 'Cancelled')
                                              and ot.delivered_by = ?
                                              GROUP BY ot.order_id, ot.ordered_at, ot.order_status
                                              ORDER BY ot.ordered_at DESC
                                          ");
                                    $showCurrentOrders->bind_param("s", $loggedInUser);
                                    $showCurrentOrders->execute();
                                    $ordersQueryResult = $showCurrentOrders->get_result();

                                    if ($ordersQueryResult->num_rows > 0) {
                                        while ($orderData = $ordersQueryResult->fetch_array()) {
                                    ?>
                                            <div class="col-xl-6 col-md-6">

                                                <div class="card border-0 rounded-4 shadow-sm position-relative overflow-hidden">

                                                    <div class="position-absolute top-0 start-0 w-100 <?php echo htmlspecialchars(statusBackgroundColor($orderData["order_status"])); ?>" style="height:6px;"></div>

                                                    <div class="card-body p-4">

                                                        <div class="d-flex align-items-center justify-content-between mb-2">

                                                            <div class="d-flex align-items-center">

                                                                <i class="bi bi-bag-fill text-warning me-2" style="font-size: 1.4rem;"></i>

                                                                <h6 class="fw-bold mb-0"> <?php echo htmlspecialchars($orderData["order_id"]); ?> </h6>

                                                            </div>

                                                        </div>

                                                        <!-- Date -->
                                                        <div class="mb-3">
                                                            <span class="text-muted small">
                                                                <?php echo htmlspecialchars(formatTimestamp($orderData["ordered_at"])); ?>
                                                            </span>
                                                        </div>

                                                        <!-- Body: Items & Price -->
                                                        <div class="mb-3">

                                                            <p class="mb-1" style="font-size: 0.9rem;">
                                                                <strong> Total Items:</strong> <?php echo htmlspecialchars($orderData["total_items"]); ?>
                                                            </p>

                                                            <p class="mb-0" style="font-size: 0.95rem;">
                                                                <strong>Total Price:</strong> Php. <?php echo htmlspecialchars(amountFormatter($orderData["total_price"])); ?>
                                                            </p>

                                                        </div>

                                                        <!-- Footer: View Details -->
                                                        <a href="home.php?page=order-details&order-id=<?php echo htmlspecialchars($orderData["order_id"]); ?>" class="btn <?php echo htmlspecialchars(statusBackgroundColor($orderData["order_status"])); ?> w-100 btn-sm">
                                                            Order Details
                                                        </a>

                                                    </div>
                                                </div>
                                            </div>
                                        
                                        <?php
                                        }
                                    } else {
                                        ?>
                                        <div class="col-12">

                                            <div class="card border-0 shadow-sm rounded-4 text-center py-5">

                                                <div class="card-body">

                                                    <i class="bi bi-bag-x text-muted mb-3" style="font-size: 3rem;"></i>

                                                    <h5 class="fw-semibold mb-2"> No Orders Yet </h5>

                                                    <p class="text-muted mb-3">
                                                        There are currently no orders available.
                                                    </p>

                                                </div>

                                            </div>

                                        </div>

                                    <?php
                                    }
                                    ?>

                                </div>

                            </div>

                        </div>

                    </div>
                    <!-- End Orders -->

                    <?php endif; ?>

                    <!-- Orders -->
                    <div class="col-lg-12">

                        <div class="card shadow-sm border-0 mb-4">

                            <div class="card-body p-4">

                                <div class="d-flex align-items-center mb-3">
                                    <div class="bg-warning rounded-circle me-3 d-flex align-items-center justify-content-center shadow-sm" style="width: 40px; height: 40px;">
                                        <i class="bi bi-check-lg text-white fs-5"></i>
                                    </div>

                                    <div>
                                        <h4 class="fw-bold mb-0"> Completed Orders Today </h4>
                                        <small class="text-muted"> List of completed orders today. </small>
                                    </div>

                                </div>

                                <div class="table-responsive">
                                    <table class="table align-middle datatable userTable">
                                        <thead>
                                            <tr>
                                                <th> Order </th>
                                                <th> Total </th>
                                                <th> Delivered at </th>
                                            </tr>
                                        </thead>

                                        <tbody>

                                            <?php
                                            $getCompletedOrders = $conn->prepare("SELECT * FROM orders_table WHERE DATE(delivered_at) = CURDATE() AND delivered_by = ? ORDER BY delivered_at DESC");
                                            $getCompletedOrders->bind_param("s", $loggedInUser);
                                            $getCompletedOrders->execute();

                                            $completedOrdersQueryResult = $getCompletedOrders->get_result();

                                            if ($completedOrdersQueryResult->num_rows > 0) {
                                                while ($orderData = $completedOrdersQueryResult->fetch_array()) {
                                            ?>
                                                    <tr>
                                                        <td class="fw-bold">
                                                            <?php echo htmlspecialchars($orderData["order_id"]); ?>
                                                        </td>

                                                        <td class="fw-bold">
                                                            ₱<?php echo htmlspecialchars(amountFormatter($orderData["total_price"])); ?>
                                                        </td>

                                                        <td>
                                                            <?php echo htmlspecialchars(formatTime($orderData["delivered_at"])); ?>
                                                        </td>
                                                    </tr>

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
                    <!-- End Orders -->

                </div>

            </div>

            <div class="col-lg-4">

                <!-- Recent Activity Card -->
                <div class="card shadow-sm border-0">

                    <div class="card-body pb-0">
                        <!-- Card Title -->
                        <h5 class="card-title mb-1">
                            Recent Activities <span class="text-muted fs-6">| Today</span>
                        </h5>

                        <!-- Activity List -->
                        <div class="activity">

                            <?php
                            $getPersonnelActivities = $conn->prepare("SELECT
                                                                            ul.*,
                                                                            ut.first_name AS 'user'
                                                                        FROM users_logs_table ul
                                                                        LEFT JOIN users_table ut
                                                                        ON ul.username = ut.username
                                                                        WHERE (? = 'Admin' OR ul.username = ?) AND DATE(ul.action_date) = CURDATE() AND ut.user_type != 'Customer'
                                                                        ORDER BY ul.action_date DESC LIMIT 25
                                                                        ");

                            $getPersonnelActivities->bind_param("ss", $userType, $loggedInUser);
                            $getPersonnelActivities->execute();

                            $activityQueryResult = $getPersonnelActivities->get_result();

                            if ($activityQueryResult->num_rows > 0) {
                                while ($activityData = $activityQueryResult->fetch_array()) {
                            ?>

                                    <!-- Activity Item -->
                                    <div class="activity-item d-flex mb-2">
                                        <div class="activite-label text-muted" style="width: 70px;">
                                            <?php echo htmlspecialchars(formatTime($activityData["action_date"])); ?>
                                        </div>

                                        <i class="bi bi-circle-fill activity-badge text-success align-self-start me-2"></i>
                                        <div class="activity-content">
                                            <span class="fw-bold">
                                                <?php echo htmlspecialchars($activityData["user"]); ?></span>: <?php echo htmlspecialchars($activityData["action_description"]); ?>
                                        </div>
                                    </div>

                            <?php
                                }
                            }
                            ?>

                        </div>
                    </div>
                </div>

            </div>

        </div>
    </section>

</main>