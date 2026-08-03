<?php
    checkAccess($userType);
?>

<?php

    $customerUsername = isset($_GET["username"]) ? htmlspecialchars(base64_decode($_GET["username"])) : null;

    if(empty($customerUsername) || $customerUsername === null) {
        notification("error", "Invalid User", "Invalid user! Please try again.");
        header("Location: home.php?page=user-accounts");
        exit();
    }

    else {
        try {
            $conn->begin_transaction();

            $validateUser = $conn->prepare("SELECT * FROM users_table WHERE username = ? AND is_verified = 1 AND user_type = 'Customer' LIMIT 1");
            $validateUser->bind_param("s", $customerUsername);
            $validateUser->execute();

            $validateUserResult = $validateUser->get_result();

            if($validateUserResult->num_rows === 1) {
                $fetchedUserData = $validateUserResult->fetch_object();

                $userProfilePicture = $fetchedUserData->profile_picture;
                $userFirstName = $fetchedUserData->first_name;
                $userMiddleName = $fetchedUserData->middle_name;
                $userLastName = $fetchedUserData->last_name;
                $userGender = $fetchedUserData->gender;
                $userEmailAddress = $fetchedUserData->email_address;
                $userMainPhoneNumber = $fetchedUserData->main_phone_number;
                $userUserType = $fetchedUserData->user_type;

                if(empty($userProfilePicture) || $userProfilePicture === null || !file_exists($profilePictureFolderPath . $userProfilePicture)) {
                    $userProfilePicture = "default-profile-image.png";
                }
            }

            else {
                notification("error", "Invalid User", "Invalid user! Please try again.");
                header("Location: home.php?page=user-accounts");
                exit();
            }
        }

        catch(mysqli_sql_exception $e) {
            $conn->rollback();
            notification("error", "Error Occurred", "Something went wrong! Please try again.");
            header("Location: home.php?page=user-accounts");
            exit();
        }
    }

?>

<!-- Main -->
<main id="main" class="main">

    <div class="pagetitle">

        <h1> <?php echo htmlspecialchars($pageTitles[$pageName]); ?> </h1>
        <nav>

            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="home.php?page=dashboard"> Home </a></li>
                <li class="breadcrumb-item"><a href="home.php?page=user-accounts"> User Accounts  </a></li>
                <li class="breadcrumb-item active"> <?php echo htmlspecialchars($pageTitles[$pageName]. ": " . $userFirstName . " " . $userLastName); ?> </li>
            </ol>

        </nav>

    </div>

    <!-- Details Main -->
    <section class="section profile">

        <div class="row">

            <div class="col-xl-4">

                <div class="card mb-2">
                    <div class="card-body profile-card pt-4 d-flex flex-column align-items-center">

                        <img
                            src="<?php echo htmlspecialchars($profilePictureFolderPath . $userProfilePicture); ?>"
                            alt="Profile Picture"
                            class="rounded-circle"
                            id="profile-preview"
                            width="110" height="110">

                        <h2> <?php echo htmlspecialchars($userFirstName . " " . $userLastName); ?> </h2>
                        <h3> <?php echo htmlspecialchars($userUserType); ?> </h3>

                    </div>
                </div>

            </div>

            <div class="col-xl-8">

                <div class="card">
                    <div class="card-body pt-3">

                        <!-- Bordered Tabs -->
                        <ul class="nav nav-tabs nav-tabs-bordered">

                            <li class="nav-item">
                                <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#profile-overview"> Profile Overview </button>
                            </li>

                            <li class="nav-item">
                                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#completed-orders"> Completed Orders </button>
                            </li>

                            <li class="nav-item">
                                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#activity-log"> Activity Log </button>
                            </li>

                        </ul>

                        <div class="tab-content pt-2">

                            <!-- Profile Overview -->
                            <div class="tab-pane fade show active profile-overview" id="profile-overview">

                                <div class="card border-0 shadow-sm rounded-4">
                                    <div class="card-body p-4">

                                        <!-- Title -->
                                        <h5 class="card-title fw-bold mb-4 text-primary">
                                            <i class="bi bi-person-circle me-2"></i>Profile Overview
                                        </h5>

                                        <div class="row g-4">

                                            <!-- Username -->
                                            <div class="col-md-12">
                                                <div class="bg-light rounded-3 p-3 h-100">
                                                    <small class="text-muted">Username</small>
                                                    <p class="fw-semibold fs-6 mb-0"><?php echo htmlspecialchars($customerUsername); ?></p>
                                                </div>
                                            </div>

                                            <!-- First Name -->
                                            <div class="col-md-6">
                                                <div class="bg-light rounded-3 p-3 h-100">
                                                    <small class="text-muted">First Name</small>
                                                    <p class="fw-semibold fs-6 mb-0"><?php echo htmlspecialchars($userFirstName); ?></p>
                                                </div>
                                            </div>

                                            <!-- Middle Name -->
                                            <div class="col-md-6">
                                                <div class="bg-light rounded-3 p-3 h-100">
                                                    <small class="text-muted">Middle Name</small>
                                                    <p class="fw-semibold fs-6 mb-0"><?php echo htmlspecialchars($userMiddleName); ?></p>
                                                </div>
                                            </div>

                                            <!-- Last Name -->
                                            <div class="col-md-6">
                                                <div class="bg-light rounded-3 p-3 h-100">
                                                    <small class="text-muted">Last Name</small>
                                                    <p class="fw-semibold fs-6 mb-0"><?php echo htmlspecialchars($userLastName); ?></p>
                                                </div>
                                            </div>

                                            <!-- Address -->
                                            <div class="col-md-6">
                                                <div class="bg-light rounded-3 p-3 h-100">
                                                    <small class="text-muted">Gender</small>
                                                    <p class="fw-semibold fs-6 mb-0"><?php echo htmlspecialchars($userGender); ?></p>
                                                </div>
                                            </div>

                                            <!-- Phone Number -->
                                            <div class="col-md-6">
                                                <div class="bg-light rounded-3 p-3 h-100">
                                                    <small class="text-muted">Phone Number</small>
                                                    <p class="fw-semibold fs-6 mb-0"><?php echo htmlspecialchars($userMainPhoneNumber); ?></p>
                                                </div>
                                            </div>

                                            <!-- Email Address -->
                                            <div class="col-md-6">
                                                <div class="bg-light rounded-3 p-3 h-100">
                                                    <small class="text-muted">Email Address</small>
                                                    <p class="fw-semibold fs-6 mb-0"><?php echo htmlspecialchars($userEmailAddress); ?></p>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                </div>

                            </div>
                            <!-- End Profile Overview -->

                            <!-- Completed Orders -->
                            <div class="tab-pane fade p-0" id="completed-orders">

                                <h5 class="card-title fw-bold m-2 text-primary">
                                    <i class="bi bi-check-circle me-2"></i>
                                    <?php echo htmlspecialchars($userFirstName . "'s Completed Orders"); ?> </h5>
                                </h5>

                                <div class="table-responsive">
                                    <table class="table align-middle datatable userTable">
                                        <thead>
                                            <tr>
                                                <th> Order </th>
                                                <th> Delivered at </th>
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
                                                                                    WHERE ot.ordered_by = ? AND ot.order_status = 'Delivered'
                                                                                    ORDER BY ot.ordered_at DESC");
                                            $getCompletedOrders->bind_param("s", $customerUsername);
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
                            <!-- Completed Orders End -->

                            <!-- User Log -->
                            <div class="tab-pane fade p-0" id="activity-log">

                                <h5 class="card-title fw-bold m-2 text-primary">
                                    <i class="bi bi-clock-history me-2"></i>
                                    <?php echo htmlspecialchars($userFirstName . "'s Activity Log"); ?> </h5>
                                </h5>

                                <div class="table-responsive">
                                    <table class="table align-middle datatable userTable">

                                        <thead>

                                            <tr>
                                                <th> Activity </th>
                                                <th> Ativity Description </th>
                                                <th> Date </th>
                                            </tr>

                                        </thead>

                                        <tbody>

                                            <?php
                                                $showUserLogs = $conn->prepare("SELECT 
                                                                                    ult.*,
                                                                                    CONCAT(ut.first_name, ' ', ut.last_name) AS 'user'
                                                                                FROM users_logs_table ult
                                                                                LEFT JOIN users_table ut
                                                                                ON ult.username = ut.username  
                                                                                WHERE ult.username = ?
                                                                                ORDER BY action_date DESC
                                                                                ");
                                                $showUserLogs->bind_param("s", $customerUsername);
                                                $showUserLogs->execute();

                                                $userLogsQueryResult = $showUserLogs->get_result();

                                                while($userLogsData = $userLogsQueryResult->fetch_array()) {
                                                    
                                            ?>

                                                <tr>

                                                    <td class="fw-bold">
                                                        <?php echo htmlspecialchars($userLogsData["action"]); ?>
                                                    </td>

                                                    <td>
                                                        <?php echo htmlspecialchars($userLogsData["action_description"]); ?>
                                                    </td>

                                                    <td>
                                                        <?php echo htmlspecialchars(formatTimestamp($userLogsData["action_date"])); ?>
                                                    </td>

                                                </tr>
                                            
                                            <?php
                                                }
                                            ?>

                                        </tbody>
                                        
                                    </table>

                                </div>

                            </div>
                            <!-- User Log End -->

                        </div>

                    </div>
                </div>

            </div>
            
        </div>

    </section>

</main>