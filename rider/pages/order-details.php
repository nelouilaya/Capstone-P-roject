<?php
$orderId = htmlspecialchars($_GET["order-id"]);

if (empty($orderId) || $orderId === null) {
  notification("error", "Invalid Order", "Order not found! Please try again.");
  header("Location: home.php?page=current-orders");
  exit();
}

try {
  $conn->begin_transaction();

  $validateOrder = $conn->prepare("SELECT
                                      ot.*,
                                      ut.*,
                                      at.*
                                    FROM orders_table ot
                                    LEFT JOIN users_table ut
                                    ON ot.ordered_by = ut.username
                                    LEFT JOIN address_table at
                                    ON ot.delivery_address = at.address_id
                                    WHERE ot.order_id = ? AND ot.order_status = 'Out for Delivery' AND ot.delivered_by = ?
                                    LIMIT 1");

  $validateOrder->bind_param("ss", $orderId, $loggedInUser);
  $validateOrder->execute();

  $orderQueryResult = $validateOrder->get_result();

  if ($orderQueryResult->num_rows === 1) {
    $orderData = $orderQueryResult->fetch_object();

    $orderedBy = $orderData->first_name . " " . $orderData->last_name;
    $deliveryAddress = $orderData->street . ", " . $orderData->barangay . ", " . $orderData->city_municipality . ", " . $orderData->province;
    $phoneNumber = $orderData->phone_number;
    $mainPhoneNumber = $orderData->main_phone_number;
    $notes = $orderData->notes ? $orderData->notes : "N/A";
    $landmark = $orderData->landmark ? $orderData->landmark : "N/A";
    $latitude = $orderData->latitude;
    $longitude = $orderData->longitude;
    $orderStatus = $orderData->order_status;
    $totalAmount = $orderData->total_price;
    $transportationType = $orderData->transportation_type;
  } 
  
  else {
    notification("error", "Invalid Order", "Order not found! Please try again.");
    header("Location: home.php?page=current-orders");
    exit();
  }
} 

catch (mysqli_sql_exception  $e) {
  $conn->rollback();
  notification("error", "Invalid Order", "Something went wrong! Please try again.");
  header("Location: home.php?page=current-orders");
  exit();
}
?>

<main id="main" class="main">

  <div class="pagetitle">

    <h1> <?php echo htmlspecialchars($pageTitles[$pageName]); ?> </h1>
    <nav>

      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="home.php?page=dashboard"> Home </a></li>
        <li class="breadcrumb-item"><a href="home.php?page=current-orders"> Current Orders </a></li>
        <li class="breadcrumb-item active"> <?php echo htmlspecialchars($pageTitles[$pageName]); ?>: <?php echo $orderId; ?> </li>
      </ol>

    </nav>

  </div>

  <section class="section">

    <div class="card rounded-4 shadow-sm p-4">

      <!-- Order Header -->
      <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="fw-bold"> <?php echo $orderId; ?> </h5>
        <span class="badge <?php echo htmlspecialchars(statusBackgroundColor($orderStatus)); ?> fs-6">
          <?php echo htmlspecialchars($orderStatus); ?>
        </span>
      </div>

      <!-- Items with Images -->
      <h6 class="fw-semibold mb-3"> 📦 Items </h6>
      <div class="row g-3 mb-4">

        <?php
        $getOrderedItems = $conn->prepare("SELECT
                                              oit.*,
                                              pt.feature_photo,
                                              pt.product_name
                                            FROM ordered_items_table oit
                                            LEFT JOIN products_table pt
                                            ON oit.product_id = pt.product_id
                                            WHERE oit.order_id = ?
                                            ORDER BY oit.total_price DESC
                                            ");
        $getOrderedItems->bind_param("s", $orderId);
        $getOrderedItems->execute();

        $orderedItemsResult = $getOrderedItems->get_result();

        if ($orderedItemsResult->num_rows > 0) {
          while ($itemData = $orderedItemsResult->fetch_array()) {
            $productImage = $itemData["feature_photo"] ?? "default-product-image.png";
        ?>

            <!-- Items -->
            <div class="col-md-12 col-lg-6">
              <div class="card rounded-3 shadow-sm p-3 d-flex flex-row align-items-center">
                <img src="<?php echo htmlspecialchars($productPictureFolderPath . $productImage); ?>" class="rounded me-3" alt="Wireless Mouse">
                <div>
                  <h6 class="mb-1 fw-bold">
                    <?php echo htmlspecialchars($itemData["product_name"]); ?>
                  </h6>
                  <p class="mb-0 text-muted">
                    Qty: <?php echo htmlspecialchars($itemData["quantity"]); ?> |
                    Price: Php. <?php echo htmlspecialchars(amountFormatter($itemData["price_each"])); ?> |
                    Total: Php. <?php echo htmlspecialchars(amountFormatter($itemData["total_price"])); ?></p>
                </div>
              </div>
            </div>

        <?php
          }
        } else {
          notification("error", "Invalid Order", "Order not found! Please try again.");
          header("Location: home.php?page=current-orders");
          exit();
        }
        ?>

      </div>

      <!-- Delivery Address -->
      <h6 class="fw-semibold mb-3"> 📍 Delivery Address </h6>
      <div class="p-3 mb-4 rounded-3 shadow-sm bg-light">
        <span class="fw-bold">
          <?php echo htmlspecialchars($orderedBy); ?>
        </span>

        <br>

        <span class="fw-bold">
          <?php echo htmlspecialchars($deliveryAddress); ?> |
          <a href="" data-bs-toggle="modal" data-bs-target="#locationModal"> View Maps </a>
        </span>

        <br>

        Phone Number: <span class="fw-bold"><?php echo htmlspecialchars($phoneNumber); ?></span> |
        Main Phone Number: <span class="fw-bold"><?php echo htmlspecialchars($mainPhoneNumber); ?></span>

        <br>

        Landmark: <span class="fw-bold"><?php echo htmlspecialchars($landmark); ?></span>
      </div>

      <!-- Order Notes -->
      <h6 class="fw-semibold mb-3"> 📝 Notes </h6>
      <div class="p-3 mb-4 rounded-3 shadow-sm bg-light">
        <?php echo htmlspecialchars($notes); ?>
      </div>

      <!-- Total Order Amount -->
      <h6 class="fw-semibold mb-3"> 💵 Total Order Amount </h6>
      <div class="p-3 mb-4 rounded-3 shadow-sm bg-light">
        Php. <?php echo htmlspecialchars(amountFormatter($totalAmount)); ?>
      </div>

      <?php
      if ($orderData->delivered_by !== null || !empty($orderData->delivered_by)):
        $getRiderData = $conn->prepare("SELECT * FROM users_table WHERE username = ? LIMIT 1");
        $getRiderData->bind_param("s", $orderData->delivered_by);
        $getRiderData->execute();

        $riderQueryResult = $getRiderData->get_result();
        $riderData = $riderQueryResult->fetch_object();

        $riderImage = $riderData->profile_picture;

        if (empty($riderImage) || $riderImage === null || !file_exists($profilePictureFolderPath . $riderImage)) {
          $riderImage = "default-profile-image.png";
        }
      ?>
        <!-- Rider Details -->
        <h6 class="fw-semibold mb-3"> 🏍️ Rider Details </h6>
        <div class="p-3 mb-4 rounded-3 shadow-sm bg-light d-flex align-items-center">

          <!-- Profile Picture -->
          <img src="<?php echo htmlspecialchars($profilePictureFolderPath . $riderImage); ?>" alt="Rider Profile"
            class="rounded-circle me-3" style="width:60px; height:60px;">

          <!-- Rider Info -->
          <div>
            <p class="mb-1"><strong> Full Name: </strong> <?php echo htmlspecialchars($riderData->first_name . " " . $riderData->last_name); ?> </p>
            <p class="mb-1"><strong> Phone: </strong> <?php echo htmlspecialchars($riderData->main_phone_number); ?> </p>
            <p class="mb-0"><strong> Transportation: </strong> <?php echo htmlspecialchars($transportationType); ?> </p>
          </div>
        </div>
      <?php
      endif;
      ?>

      <!-- Order Actions Card -->
      <div class="card rounded-4 shadow-sm p-4 mb-4">

        <!-- Update Status Section -->
        <h6 class="fw-semibold mb-3"> 🔄 Update Status </h6>

        <?php
          if($orderStatus === "Out for Delivery") {
        ?>
          <form method="POST" action="../process/admin/orderManagement.php" class="mb-4" id="updateStatusForm">

            <input type="hidden" name="orderId" value="<?php echo $orderId; ?>">
            <input type="hidden" name="orderStatus" value="Delivered">
            <input type="hidden" name="updateOrderStatus" value="1">

            <div class="row g-3 align-items-end">

              <div class="col-md-12">

                <button 
                type="submit" 
                class="btn btn-success w-100"
                onclick="confirmAction(
                    event,
                    this.form,
                    'updateStatusForm',
                    'Confirm Deliver?',
                    'question',
                    'Confirm that this order has been delivered successfully.',
                    'Confirm Deliver',
                    '#2eca6a'
                )"
                title="Confirm Deliver"
                >
                  Order Delivered
                </button>

              </div>

            </div>

          </form>
        <?php
          } else {
        ?>
          <form method="POST" action="../process/admin/orderManagement.php" class="mb-4">

            <input type="hidden" name="orderId" value="<?php echo $orderId; ?>">
            <input type="hidden" name="currentStatus" value="<?php echo $orderStatus; ?>">

            <div class="row g-3 align-items-end">

              <div class="col-md-6">

                <select class="form-select" name="orderStatus" required>

                  <?php if ($orderStatus === "Pending"): ?>
                    <option value="" selected disabled> Pending </option>
                    <option value="Confirmed"> Confirmed </option>
                    <option value="Preparing Order"> Preparing Order
                    </option>
                    <option value="Out for Delivery"> Out for Delivery </option>
                  <?php endif; ?>

                  <?php if ($orderStatus === "Confirmed"): ?>
                    <option selected disabled value=""> Confirmed </option>
                    <option value="Preparing Order"> Preparing Order </option>
                    <option value="Out for Delivery"> Out for Delivery </option>
                  <?php endif; ?>

                  <?php if ($orderStatus === "Preparing Order"): ?>
                    <option selected disabled value=""> Preparing Order </option>
                    <option value="Out for Delivery"> Out for Delivery </option>
                  <?php endif; ?>

                </select>

              </div>

              <div class="col-md-6">

                <button type="submit" name="updateOrderStatus" class="btn btn-success w-100">
                  Update Status
                </button>

              </div>

            </div>

          </form>
        <?php
          }
        ?>

      <?php
        if ($orderData->delivered_by === null || empty($orderData->delivered_by)):
      ?>

        <!-- Assign Rider Section -->
        <h6 class="fw-semibold mb-3"> 🏍️ Assign Rider </h6>

        <form method="POST" action="../process/admin/orderManagement.php">

          <input type="hidden" name="orderId" value="<?php echo $orderId; ?>">
          
          <div class="row g-3 align-items-end">

            <div class="col-md-4">
              <select class="form-select" name="riderId" required>

                <option value="" disabled selected> Select Rider </option>

                <?php
                  $getRidersList = $conn->prepare("SELECT * FROM users_table WHERE is_verified = 1 AND user_type = 'Rider'");
                  $getRidersList->execute();

                  $ridersQueryResult = $getRidersList->get_result();

                  while($riderData = $ridersQueryResult->fetch_array()) {
                    ?>
                      <option value="<?php echo htmlspecialchars($riderData["username"]); ?>">
                        <?php echo htmlspecialchars($riderData["first_name"] . " " . $riderData["last_name"]); ?>
                      </option>
                    <?php
                  }
                ?>
              </select>

            </div>

            <div class="col-md-4">
              <select class="form-select" name="transportationType" required>

                <option value="" disabled selected> Transportation Type </option>
                <option value="Bicycle"> Bicycle </option>
                <option value="Tricycle"> Tricycle </option>
                <option value="Motorcycle"> Motorcycle </option>
                <option value="Car"> Car </option>
                <option value="E-Bike"> E-Bike </option>
                
              </select>

            </div>

            <div class="col-md-4">

              <button type="submit" name="assignRider" class="btn btn-warning w-100">
                Assign Rider
              </button>

            </div>

          </div>

        </form>

      <?php
        endif;
      ?>

      </div>

    </div>

  </section>

</main>

<style>
  /* Hover effect for product cards */
  .card:hover {
    transform: translateY(-2px);
    transition: 0.3s;
    box-shadow: 0 0.6rem 1rem rgba(0, 0, 0, 0.1);
  }

  .card img {
    width: 80px;
    height: 80px;
    object-fit: cover;
  }
</style>

<!-- Modal -->
<div class="modal fade" id="locationModal" tabindex="-1" aria-labelledby="googleMapModalLabel" aria-hidden="true">

  <div class="modal-dialog modal-xl modal-dialog-centered">

    <div class="modal-content">

      <div class="modal-header bg-warning">

        <h5 class="modal-title" id="googleMapModalLabel"> <?php echo htmlspecialchars($orderedBy . "' s Location"); ?> </h5>

        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        
      </div>

      <div class="modal-body p-0">

        <div id="map" style="width: 100%; height: 500px;"></div>

        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"> Close </button>
        </div>

      </div>

    </div>

  </div>

</div>

<script>
  let map;
  let loc1 = L.latLng(10.6921951, 122.477569); // fixed location
  let loc2 = L.latLng(<?php echo $latitude; ?>, <?php echo $longitude; ?>); // user location

  // Function to create the map
  function initMap() {
    map = L.map('map').setView([(loc1.lat + loc2.lat)/2, (loc1.lng + loc2.lng)/2], 14);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
      attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    L.marker(loc1).addTo(map).bindPopup("Groove Monkey Bistro");
    L.marker(loc2).addTo(map).bindPopup("<?php echo $orderedBy . "'s Location"; ?>");

    L.polyline([loc1, loc2], {
      color: 'blue',
      weight: 5,
      opacity: 0.7,
      dashArray: '10,10'
    }).addTo(map);

    const distanceMeters = loc1.distanceTo(loc2);
    const distanceText = distanceMeters >= 1000 ? (distanceMeters/1000).toFixed(2) + " km" : distanceMeters.toFixed(2) + " m";
    document.getElementById('info').innerText = "Distance: " + distanceText;
  }

  // Bootstrap modal event: map init after shown
  var locationModal = document.getElementById('locationModal');
  locationModal.addEventListener('shown.bs.modal', function () {
    if (!map) {
      initMap();
    } 
    
    else {
      map.invalidateSize(); // refresh map if already created
    }
  });
</script>>