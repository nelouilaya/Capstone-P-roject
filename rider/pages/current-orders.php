<main id="main" class="main">

  <?php
  include_once "../includes/admin/titlepage.php";
  ?>

  <section class="section">
    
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
                                              WHERE ot.order_status = 'Out for Delivery'
                                              AND ot.delivered_by = ?
                                              GROUP BY ot.order_id, ot.ordered_at, ot.order_status
                                              ORDER BY ot.ordered_at DESC
                                          ");
      $showCurrentOrders->bind_param("s", $loggedInUser);
      $showCurrentOrders->execute();
      $ordersQueryResult = $showCurrentOrders->get_result();

      if ($ordersQueryResult->num_rows > 0) {
        while ($orderData = $ordersQueryResult->fetch_array()) {
      ?>
          <div class="col-xl-4 col-md-6">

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

  </section>

</main>