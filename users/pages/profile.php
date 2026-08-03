<?php
    include_once "../includes/users/titlepage.php";

    $profileTab = false;
    $addressTab = false;
    $ordersTab = false;
    $completedOrdersTab = false;
    $cancelledOrdersTab = false;
    $passwordsTab = false;
    $activityTab = false;

    $activeTab = "profile";

    if (isset($_GET["profileTab"]) && isset($_GET["profileTab"]) === true) {
        $activeTab = "profile";
    } else if (isset($_GET["addressTab"]) && isset($_GET["addressTab"])  === true) {
        $activeTab = "address";
    } else if (isset($_GET["inboxTab"]) && isset($_GET["inboxTab"]) === true) {
        $activeTab = "inbox";
    } else if (isset($_GET["ordersTab"]) && isset($_GET["ordersTab"])  === true) {
        $activeTab = "orders";
    } else if (isset($_GET["completedOrdersTab"]) && isset($_GET["completedOrdersTab"])  === true) {
        $activeTab = "completedOrders";
    } else if (isset($_GET["cancelledOrdersTab"]) && isset($_GET["cancelledOrdersTab"])  === true) {
        $activeTab = "cancelledOrders";
    } else if (isset($_GET["passwordsTab"]) && isset($_GET["passwordsTab"])  === true) {
        $activeTab = "password";
    } else if (isset($_GET["activityTab"]) && isset($_GET["activityTab"])  === true) {
        $activeTab = "activity";
    }

?>

<section id="user-dashboard" class="p_3 bg-light">

    <div class="container-xl">
        <div class="row">

            <!-- Sidebar -->
            <div class="col-lg-3 col-md-4 mb-4">

                <div class="card shadow-sm border-0">

                    <div class="card-body text-center">

                        <img src="<?php echo htmlspecialchars($profilePictureFolderPath . $profilePicture); ?>" class="rounded-circle mb-3"
                            alt="User Profile" width="120" height="110">

                        <h5 class="mb-1">
                            <?php echo htmlspecialchars($firstName . " " . $lastName); ?>
                        </h5>
                        <p class="text-muted mb-3">
                            <?php echo htmlspecialchars($userType); ?>
                        </p>

                    </div>

                    <div class="list-group list-group-flush" id="dashboard-tabs" role="tablist">

                        <a class="list-group-item list-group-item-action d-flex align-items-center gap-2 <?php echo htmlspecialchars($activeTab === "profile" ? "active" : ""); ?>"
                            id="profile-tab" data-bs-toggle="list" href="#profile" role="tab"
                            aria-controls="profile">
                            <i class="bi bi-person-circle fs-5"></i>
                            Profile
                        </a>

                        <a class="list-group-item list-group-item-action d-flex align-items-center gap-2 <?php echo htmlspecialchars($activeTab === "address" ? "active" : ""); ?>"
                            id="address-tab" data-bs-toggle="list" href="#address" role="tab"
                            aria-controls="address">
                            <i class="bi bi-geo-alt-fill fs-5"></i>
                            My Address
                        </a>

                        <a class="list-group-item list-group-item-action d-flex align-items-center gap-2 <?php echo htmlspecialchars($activeTab === "inbox" ? "active" : ""); ?>"
                            id="myinbox-tab" data-bs-toggle="list" href="#myInbox" role="tab"
                            aria-controls="myorders">

                            <i class="bi bi-envelope-fill fs-5"></i>
                            Inbox

                            <span class="badge bg-warning rounded-circle"> <?php echo htmlspecialchars($unreadInboxCount); ?> </span>
                        </a>

                        <a class="list-group-item list-group-item-action d-flex align-items-center gap-2 <?php echo htmlspecialchars($activeTab === "orders" ? "active" : ""); ?>"
                            id="myorders-tab" data-bs-toggle="list" href="#myorders" role="tab"
                            aria-controls="myorders">

                            <i class="bi bi-bag-fill fs-5"></i>
                            My Orders

                            <span class="badge bg-warning rounded-circle"> <?php echo htmlspecialchars($ordersCount); ?> </span>
                        </a>

                        <a class="list-group-item list-group-item-action d-flex align-items-center gap-2 <?php echo htmlspecialchars($activeTab === "completedOrders" ? "active" : ""); ?>"
                            id="completed-tab" data-bs-toggle="list" href="#completed" role="tab"
                            aria-controls="completed">
                            <i class="bi bi-bag-check-fill fs-5"></i>
                            Completed Orders
                        </a>

                        <a class="list-group-item list-group-item-action d-flex align-items-center gap-2 <?php echo htmlspecialchars($activeTab === "cancelledOrders" ? "active" : ""); ?>"
                            id="cancelled-tab" data-bs-toggle="list" href="#cancelled" role="tab"
                            aria-controls="cancelled">
                            <i class="bi bi-bag-x-fill fs-5"></i>
                            Cancelled Orders
                        </a>

                        <a class="list-group-item list-group-item-action d-flex align-items-center gap-2 <?php echo htmlspecialchars($activeTab === "password" ? "active" : ""); ?>"
                            id="password-tab" data-bs-toggle="list" href="#password" role="tab"
                            aria-controls="password">
                            <i class="bi bi-shield-lock-fill fs-5"></i>
                            Password Management
                        </a>

                        <a class="list-group-item list-group-item-action d-flex align-items-center gap-2 <?php echo htmlspecialchars($activeTab === "activity" ? "active" : ""); ?>"
                            id="activity-tab" data-bs-toggle="list" href="#activity" role="tab"
                            aria-controls="activity">
                            <i class="bi bi-clock-history fs-5"></i>
                            Activity Log
                        </a>

                        <a class="list-group-item list-group-item-action text-danger d-flex align-items-center gap-2"
                            href="../logout.php">
                            <i class="bi bi-box-arrow-left fs-5"></i>
                            Logout
                        </a>

                    </div>

                </div>

            </div>

            <!-- Main Content -->
            <div class="col-lg-9 col-md-8">

                <div class="tab-content" id="dashboard-tabContent">

                    <!-- Profile Tab -->
                    <div class="tab-pane fade <?php echo htmlspecialchars($activeTab === "profile" ? "show active" : ""); ?>" id="profile" role="tabpanel" aria-labelledby="profile-tab">

                        <div class="card shadow-sm border-0 mb-4">

                            <div class="card-header">

                                <h4 class="mb-3 mt-3"> 
                                    <i class="bi bi-person-circle"></i>
                                    Profile Information <i class="fw-light fs-5">(Updated at: <?php echo htmlspecialchars($updatedAt); ?>)</i>
                                </h4>

                            </div>

                            <div class="card-body">

                                <h4 class="mb-3">  </h4>

                                <hr>

                                <form action="../process/global/userUpdateProfile.php" method="POST" autocomplete="off">

                                    <div>

                                        <div class="col-lg-12">

                                            <div class="row">

                                                <div class="col-lg-6 col-md-12 mb-3">
                                                    <label class="form-label"> First Name: </label>
                                                    <input type="text" class="form-control" value="<?php echo htmlspecialchars($firstName); ?>" name="firstName" required>
                                                </div>

                                                <div class="col-lg-6 col-md-12">
                                                    <label class="form-label"> Last Name: </label>
                                                    <input type="text" class="form-control" value="<?php echo htmlspecialchars($lastName); ?>" name="lastName" required>
                                                </div>

                                            </div>

                                        </div>

                                        <div class="col-lg-12">

                                            <div class="row">

                                                <div class="col-lg-6 col-md-12 mb-3">
                                                    <label class="form-label"> Middle Name (Optional): </label>
                                                    <input type="text" class="form-control" value="<?php echo htmlspecialchars($middleName); ?>" name="middleName">
                                                </div>

                                                <div class="col-lg-6 col-md-12">
                                                    <label class="form-label"> Gender: </label>
                                                    <select class="form-select" name="gender">
                                                        <option value="Male" <?php echo htmlspecialchars($gender === "Male" ? "selected" : ""); ?>> Male </option>
                                                        <option value="Female" <?php echo htmlspecialchars($gender === "Female" ? "selected" : ""); ?>> Female </option>
                                                        <option value="Others" <?php echo htmlspecialchars($gender === "Others" ? "selected" : ""); ?>> Others </option>
                                                    </select>
                                                </div>

                                            </div>

                                        </div>

                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label"> Main Phone Number: </label>
                                        <input
                                            type="text"
                                            class="form-control"
                                            value="<?php echo htmlspecialchars($mainPhoneNumber); ?>"
                                            name="mainPhoneNumber"
                                            data-bs-toggle="tooltip"
                                            data-bs-html="true"
                                            data-bs-placement="bottom"
                                            data-bs-title='
                                            <span style="font-weight:bold;"> Your <b>Phone Number</b> Must:</span>
                                            <ul class="fw-bold mb-0" style="margin:0; padding-left:18px; list-style-type:disc;">
                                                <li>Start with +63 or 09</li>
                                                <li>Contain 10-11 digits</li>
                                                <li>Example: +639123456789 or 09123456789</li>
                                            </ul>
                                        '
                                            pattern="^(\+63\d{10}|09\d{9})$"
                                            required>

                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label"> Username: </label>
                                        <input type="text" class="form-control" value="<?php echo htmlspecialchars($username); ?>" readonly disabled>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label"> Email Address: </label>
                                        <input type="email" class="form-control" value="<?php echo htmlspecialchars($emailAddress); ?>" readonly disabled>
                                    </div>

                                    <button type="submit" class="btn btn-warning" name="submitUpdateProfile"> Update Profile </button>

                                </form>

                            </div>

                        </div>

                        <div class="card shadow-sm border-0 mb-4">

                            <div class="card-body">

                                <h4 class="mb-3"> Profile Picture </h4>

                                <hr>

                                <form action="../process/global/userUpdateProfile.php" method="POST" autocomplete="off" enctype="multipart/form-data">

                                    <div class="mb-3">

                                        <div class="col-lg-12">

                                            <div class="row">

                                                <div class="col-lg-6 col-md-12 mb-3">

                                                    <label class="form-label fw-bold"> Upload Photo: </label>

                                                    <input type="file" class="form-control" id="imageInput" accept="image/png, image/jpeg, image/jpg" name="profilePicture" required>

                                                    <small class="d-block mt-1 text-muted">
                                                        Accepted formats: PNG, JPG, JPEG
                                                    </small>

                                                </div>

                                                <!-- Photo Preview -->
                                                <div class="col-lg-6 col-md-12 text-center">
                                                    <label class="form-label fw-bold d-block"> Preview: </label>
                                                    <img id="imagePreview"
                                                        src="<?php echo htmlspecialchars($profilePictureFolderPath . $profilePicture); ?>"
                                                        alt="Photo Preview" class="img-fluid rounded-circle border"
                                                        style="max-width:150px; height:140px;"
                                                        width="150px"
                                                        height="150px">
                                                </div>

                                            </div>

                                        </div>

                                    </div>

                                    <button type="submit" class="btn btn-warning" name="submitProfilePicture"> Update Profile Picture </button>

                                </form>

                            </div>

                        </div>

                    </div>

                    <!-- My Address Tab -->
                    <div class="tab-pane fade <?php echo htmlspecialchars($activeTab === "address" ? "show active" : ""); ?>" id="address" role="tabpanel"
                        aria-labelledby="address-tab">

                        <div class="card shadow-sm border-0 mb-4">

                            <div class="card-header">
                                <h4 class="mb-3 mt-3"> 
                                    <i class="bi bi-geo-alt-fill"></i>
                                    My Addresses 
                                </h4>
                            </div>

                            <div class="card-body">

                                <ul class="list-group">

                                    <?php
                                    $getAddressList = $conn->prepare("SELECT * FROM address_table WHERE username = ?");
                                    $getAddressList->bind_param("s", $username);
                                    $getAddressList->execute();

                                    $queryResult = $getAddressList->get_result();
                                    $addressCount = $queryResult->num_rows;

                                    while ($addressData = $queryResult->fetch_array()) {
                                        $displayAddressName = $addressData["street"] . ", " . $addressData["barangay"] . ", " . $addressData["city_municipality"] . ", " . $addressData["province"];
                                    ?>
                                        <li
                                            class="list-group-item d-flex justify-content-between align-items-center border border-2 border-<?php echo $addressData["is_default"] === 1 ? "success" : "secondary"; ?> mb-2">

                                            <div class="p-2">
                                                <div class="fw-bold">
                                                    <?php echo htmlspecialchars($displayAddressName); ?>
                                                </div>

                                                <div>
                                                    <?php echo htmlspecialchars($addressData["phone_number"]); ?>
                                                </div>

                                                <div>
                                                    Landmark: <?php echo htmlspecialchars($addressData["landmark"] ? $addressData["landmark"] : "N/A"); ?>
                                                </div>
                                            </div>

                                            <span class="d-flex justify-content-between align-items-center gap-1">

                                                <?php
                                                if ($addressData["is_default"] === 1) {
                                                ?>
                                                    <span class="text-success mx-1" style="font-size: 11px;">
                                                        Default Address
                                                    </span>
                                                <?php
                                                } else {
                                                ?>
                                                    <form action="../process/global/userUpdateProfile.php" method="POST" id="setDefaultAddressForm">
                                                        <input type="hidden" name="addressId" value="<?php echo htmlspecialchars(base64_encode($addressData["address_id"])); ?>">
                                                        <input type="hidden" name="submitDefaultAddress" value="1">

                                                        <button
                                                            class="btn btn-outline-success btn-sm"
                                                            type="submit"
                                                            onclick="confirmAction(
                                                        event,
                                                        this.form,
                                                        'setDefaultAddressForm',
                                                        'Set Default Address?',
                                                        'question',
                                                        'Are you sure you want to set this address as your default address?',
                                                        'Set Default Address',
                                                        '#2eca6a'
                                                    )"
                                                            title="Set Default Address">
                                                            <i class="bi bi-house-check-fill"></i>
                                                        </button>
                                                    </form>
                                                <?php
                                                }
                                                ?>

                                                <form action="../process/global/userUpdateProfile.php" method="POST" id="deleteAddressForm">
                                                    <input type="hidden" name="addressId" value="<?php echo htmlspecialchars(base64_encode($addressData["address_id"])); ?>">
                                                    <input type="hidden" name="submitDeleteAddress" value="1">
                                                    <button
                                                        class="btn btn-outline-danger btn-sm"
                                                        type="submit"
                                                        onclick="confirmAction(
                                                    event,
                                                    this.form,
                                                    'deleteAddressForm',
                                                    'Delete Address?',
                                                    'question',
                                                    'Are you sure you want to delete this address?',
                                                    'Delete Address',
                                                    '#dc3545'
                                                )"
                                                        title="Delete Address">
                                                        <i class="bi bi-trash-fill"></i>
                                                    </button>
                                                </form>

                                            </span>

                                        </li>
                                    <?php
                                    }
                                    ?>

                                </ul>

                                <div class="d-flex align-items-center gap-1 justify-content-between">
                                    <?php
                                    if ($addressCount < 3) {
                                    ?>
                                        <button class="btn btn-success mt-3" data-bs-toggle="modal"
                                            data-bs-target="#addAddressModal">
                                            <i class="bi bi-plus-circle mx-1"></i>
                                            Add New Address
                                        </button>
                                    <?php
                                    } else {
                                    ?>
                                        <span class="text-danger"> Only maximum of 3 addresses allowed! </span>
                                    <?php
                                    }
                                    ?>

                                    <div>
                                        My Addresses: <?php echo htmlspecialchars($addressCount); ?>/3
                                    </div>
                                </div>

                            </div>

                        </div>

                    </div>

                    <!-- My Inbox Tab -->
                    <div class="tab-pane fade <?php echo htmlspecialchars($activeTab === "inbox" ? "show active" : ""); ?>" id="myInbox" role="tabpanel"
                        aria-labelledby="address-tab">

                        <div class="card shadow-sm mb-4">

                            <div class="card-header">

                                <h4 class="mb-3 mt-3"> 
                                    <i class="bi bi-envelope-fill"></i>
                                    My Inbox 
                                </h4>

                            </div>

                            <div class="card-body">

                                <div class="list-group" style="max-height: 500px; overflow-y: auto;">

                                    <?php
                                        $getInboxItems = $conn->prepare("SELECT * FROM inbox_table WHERE recipient = ? ORDER BY date_added DESC");
                                        $getInboxItems->bind_param("s", $username);
                                        $getInboxItems->execute();

                                        $inboxQueryResult = $getInboxItems->get_result();

                                        if($inboxQueryResult->num_rows > 0) {
                                            while($inboxData = $inboxQueryResult->fetch_array()) {
                                    ?>

                                            <!-- Item -->
                                            
                                            <div class="list-group-item d-flex justify-content-between align-items-center <?php echo $inboxData["is_read"] === 1 ? "" : "bg-light"; ?>">

                                                <div class="d-flex align-items-center gap-2">

                                                    <i class="bi bi-envelope-fill fs-5 text-primary"></i>

                                                    <div>
                                                        <div class="fw-bold"> <?php echo htmlspecialchars($inboxData["title"]); ?> </div>

                                                        <small> <?php echo htmlspecialchars($inboxData["message"]); ?> </small>

                                                        <br>

                                                        <small class="text-muted" style="font-size: 12px;">
                                                            <?php echo htmlspecialchars(formatDate($inboxData["date_added"])); ?> • <?php echo htmlspecialchars(formatTime($inboxData["date_added"])); ?>
                                                        </small>

                                                    </div>

                                                </div>

                                                <div class="d-flex align-items-center gap-1">

                                                    <?php if($inboxData["is_read"] === 0 ): ?>
                                                        <form action="../process/users/orderManagement.php" method="POST">
                                                            <input type="hidden" name="inboxId" value="<?php echo base64_encode($inboxData["inbox_id"]); ?>">
                                                            <button class="btn btn-sm btn-outline-success" type="submit" title="Mark as Read" name="markAsRead">
                                                                <i class="bi bi-check-lg"></i>
                                                            </button>
                                                        </form>
                                                    <?php endif; ?>

                                                    <form action="../process/users/orderManagement.php" method="POST">
                                                        <input type="hidden" name="inboxId" value="<?php echo base64_encode($inboxData["inbox_id"]); ?>">
                                                        <button class="btn btn-sm btn-outline-danger" type="submit" title="Delete Message" name="deleteInbox">
                                                            <i class="bi bi-trash"></i>
                                                        </button>
                                                    </form>

                                                </div>
        
                                            </div>
                                            
                                    <?php
                                            }
                                        } else {
                                    ?>

                                    <div class="d-flex flex-column justify-content-center align-items-center py-5">
                                        <i class="bi bi-envelope-x-fill text-warning" style="font-size: 4rem;"></i>
                                        <h5 class="mt-3 fw-bold"> No Messages </h5>
                                        <p class="text-muted text-center" style="max-width: 300px;">
                                            Your inbox is empty. Once you receive messages, they will appear here.
                                        </p>
                                    </div>

                                    <?php
                                        }
                                    ?>

                                </div>

                            </div>

                        </div>

                    </div>

                    <!-- My Orders -->
                    <div class="tab-pane fade <?php echo htmlspecialchars($activeTab === "orders" ? "show active" : ""); ?>" id="myorders" role="tabpanel" aria-labelledby="myorders-tab">

                        <div class="card shadow-sm border-0 mb-4">

                            <div class="card-header">

                                <h4 class="mb-3 mt-3"> 
                                    <i class="bi bi-bag-fill"></i>
                                    My Orders 
                                </h4>

                            </div>

                            <div class="card-body">

                                <div class="table-responsive">
                                    <table class="table align-middle datatable userTable">
                                        <thead>
                                            <tr>
                                                <th> Order # </th>
                                                <th> Date Ordered </th>
                                                <th> Status </th>
                                                <th> Total </th>
                                                <th> Details </th>
                                            </tr>
                                        </thead>

                                        <tbody>

                                            <?php
                                                $getOrders = $conn->prepare("SELECT 
                                                                                ot.*,
                                                                                at.* 
                                                                            FROM orders_table ot
                                                                            LEFT JOIN address_table at
                                                                            ON ot.delivery_address = at.address_id 
                                                                            WHERE ot.ordered_by = ? AND ot.order_status NOT IN('Cancelled', 'Delivered') 
                                                                            ORDER BY ot.ordered_at DESC");
                                                $getOrders->bind_param("s", $username);
                                                $getOrders->execute();

                                                $ordersQueryResult = $getOrders->get_result();

                                                if($ordersQueryResult->num_rows > 0) {
                                                    while($orderData = $ordersQueryResult->fetch_array()) {
                                                        $orderId = htmlspecialchars($orderData["order_id"]);
                                                        $displayDeliveryAddress= htmlspecialchars($orderData["street"] . ", " . $orderData["barangay"]. ", " . $orderData["city_municipality"] . ", " . $orderData["province"]);
                                                        $phoneNumber = htmlspecialchars($orderData["phone_number"]);
                                                        $landmark = htmlspecialchars($orderData["landmark"] ? $orderData["landmark"] : "N/A");
                                            ?>
                                                    <tr>
                                                        <td class="fw-bold">
                                                            <?php echo htmlspecialchars($orderId); ?>
                                                        </td>

                                                        <td>
                                                            <?php echo htmlspecialchars(formatTimestamp($orderData["ordered_at"])); ?>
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
                                                                    data-bs-target="#view-<?php echo $orderId; ?>" title="View Order Details">
                                                                    <i class="bi bi-list-ul"></i>
                                                                </a>

                                                                <?php if($orderData["order_status"] === "Pending"): ?>
                                                                    <button 
                                                                    class="btn btn-outline-danger btn-sm fw-bold" 
                                                                    title="Cancel Order"
                                                                    data-bs-toggle="modal"
                                                                    data-bs-target="#cancel-order-<?php echo $orderId; ?>"
                                                                    >
                                                                        <i class="bi bi-x"></i>
                                                                    </button>
                                                                <?php endif; ?>
                                                            </div>
                                                        </td>
                                                    </tr>

                                                    <!-- Order Details -->
                                                    <div class="modal fade" id="view-<?php echo $orderId; ?>" tabindex="-1" aria-labelledby="OrderDetailsModalLabel" aria-hidden="true">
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
                                                                        <div class="card-header bg-light fw-bold">Delivery Address</div>
                                                                        <div class="card-body">
                                                                            <p class="mb-1"><?php echo $displayDeliveryAddress; ?></p>
                                                                            <p class="mb-0">
                                                                                <?php echo $phoneNumber; ?> | 
                                                                                <span class="text-muted"> Landmark: <?php echo $landmark; ?> </span>
                                                                            </p>
                                                                        </div>
                                                                    </div>

                                                                    <!-- Ordered Items -->
                                                                    <div class="card mb-4 shadow-sm">
                                                                        <div class="card-header bg-light fw-bold"> Ordered Items </div>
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

                                                                            while($orderItemData = $orderedOItemsResult->fetch_array()) {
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
                                                                        <div class="card-header bg-light fw-bold"> Notes </div>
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
                                                                                "Confirmed" => "Confirmed",
                                                                                "Preparing Order" => "Preparing Order",
                                                                                "Out for Delivery" => "Out for Delivery",
                                                                                "Delivered" => "Delivered",
                                                                            ];
                                                                            $orderPriority = ["Pending", "Confirmed", "Preparing Order", "Out for Delivery", "Delivered"];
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
                                                                                    switch($stepStatus){
                                                                                        case "Pending": echo "bi-cart-check-fill"; break;
                                                                                        case "Confirmed": echo "bi-patch-check-fill"; break;
                                                                                        case "Preparing Order": echo "bi-clock-history"; break;
                                                                                        case "Out for Delivery": echo "bi-truck"; break;
                                                                                        case "Delivered": echo "bi-check-circle"; break;
                                                                                    } 
                                                                                ?> <?php echo $iconColor; ?> fs-3 mb-1"></i>
                                                                                <p class="small mb-0"><?php echo $stepName; ?></p>

                                                                                <?php if (!$isLast): ?>
                                                                                <div class="position-absolute top-50 start-100 translate-middle" style="width: 60px; height: 4px; background-color: <?php echo $lineColor; ?>;"></div>
                                                                                <?php endif; ?>
                                                                            </div>
                                                                            <?php $i++; endforeach; ?>
                                                                        </div>
                                                                    </div>

                                                                    <!-- Rider Info -->
                                                                    <?php if($orderData["delivered_by"] !== null):
                                                                        $getRiderData = $conn->prepare("SELECT * FROM users_table WHERE username = ?");
                                                                        $getRiderData->bind_param("s", $orderData["delivered_by"]);
                                                                        $getRiderData->execute();
                                                                        $riderQueryResult = $getRiderData->get_result();

                                                                        while($riderData = $riderQueryResult->fetch_object()):
                                                                            $riderImage = $riderData->profile_picture;
                                                                            if(empty($riderImage) || !file_exists($productPictureFolderPath . $riderImage)) {
                                                                                $riderImage = "default-profile-image.png";
                                                                            }
                                                                    ?>
                                                                    <div class="card mb-4 shadow-sm">
                                                                        <div class="card-header bg-light fw-bold"> Rider Information </div>
                                                                        <div class="card-body d-flex align-items-center gap-3">
                                                                            <img src="<?php echo htmlspecialchars($profilePictureFolderPath . $riderImage); ?>" alt="Rider Image" class="rounded-circle" width="60" height="60">
                                                                            <div>
                                                                                <div class="fw-bold"><?php echo htmlspecialchars($riderData->first_name . " " . $riderData->last_name); ?> </div>
                                                                                <small class="text-muted"> Contact: <?php echo htmlspecialchars($riderData->main_phone_number); ?> </small><br>
                                                                                <small class="text-muted"> Transport: <?php echo htmlspecialchars($orderData["transportation_type"]); ?> </small>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <?php endwhile; endif; ?>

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

                                                    <?php if($orderData["order_status"] === "Pending"): ?>
                                                        <!-- Cancel Order -->
                                                        <div class="modal fade" id="cancel-order-<?php echo $orderId; ?>" tabindex="-1" aria-labelledby="CancelOrderModalLabel" aria-hidden="true">
                                                            <div class="modal-dialog modal-dialog-centered">
                                                                <div class="modal-content border-0 rounded-4 shadow-lg">

                                                                    <!-- Modal Header -->
                                                                    <div class="modal-header bg-danger text-white rounded-top-4">
                                                                        <h5 class="modal-title" id="CancelOrderModalLabel"> Cancel Order #: <?php echo $orderId; ?></h5>
                                                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                                                    </div>

                                                                    <!-- Modal Body -->
                                                                    <div class="modal-body p-4">
                                                                        <p class="mb-3"> Please select a reason for cancelling this order. This action cannot be undone. </p>

                                                                        <form method="POST" action="../process/users/orderManagement.php" id="cancelOrderForm">

                                                                            <input type="hidden" name="orderId" value="<?php echo base64_encode($orderId); ?>">
                                                                            <input type="hidden" name="cancelOrder" value="1">
                                                                            <!-- Radio Button List -->
                                                                            <div class="mb-3">

                                                                                <div class="form-check">
                                                                                    <input class="form-check-input" type="radio" name="reasonForCancelling" id="reason1-<?php echo $orderId; ?>" value="Ordered by Mistake" required>
                                                                                    <label class="form-check-label" for="reason1-<?php echo $orderId; ?>"> Ordered by Mistake </label>
                                                                                </div>

                                                                                <div class="form-check">
                                                                                    <input class="form-check-input" type="radio" name="reasonForCancelling" id="reason2-<?php echo $orderId; ?>" value="Need to Change Products" required>
                                                                                    <label class="form-check-label" for="reason1-<?php echo $orderId; ?>"> Need to Change Products </label>
                                                                                </div>

                                                                                <div class="form-check">
                                                                                    <input class="form-check-input" type="radio" name="reasonForCancelling" id="reason3-<?php echo $orderId; ?>" value="Found a Better Price">
                                                                                    <label class="form-check-label" for="reason2-<?php echo $orderId; ?>"> Found a Better Price </label>
                                                                                </div>

                                                                                <div class="form-check">
                                                                                    <input class="form-check-input" type="radio" name="reasonForCancelling" id="reason4-<?php echo $orderId; ?>" value="Change of Mind">
                                                                                    <label class="form-check-label" for="reason3-<?php echo $orderId; ?>"> Change of Mind </label>
                                                                                </div>

                                                                                <div class="form-check">
                                                                                    <input class="form-check-input" type="radio" name="reasonForCancelling" id="reason5-<?php echo $orderId; ?>" value="Others">
                                                                                    <label class="form-check-label" for="reason4-<?php echo $orderId; ?>"> Others </label>
                                                                                </div>

                                                                            </div>

                                                                            <!-- Warning Note -->
                                                                            <div class="alert alert-warning small py-2" role="alert">
                                                                                Once cancelled, the order cannot be restored.
                                                                            </div>

                                                                            <!-- Modal Actions -->
                                                                            <div class="d-flex justify-content-end gap-2">
                                                                                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal"> Close </button>
                                                                            
                                                                                <button 
                                                                                type="submit"  
                                                                                class="btn btn-danger"
                                                                                onclick="confirmAction(
                                                                                    event,
                                                                                    this.form,
                                                                                    'cancelOrderForm',
                                                                                    'Cancel Order?',
                                                                                    'question',
                                                                                    'Are you sure you want to cancel this order?',
                                                                                    'Cancel Order',
                                                                                    '#dc3545'
                                                                                )"
                                                                                >
                                                                                    Cancel Order
                                                                                </button>
                                                                            </div>
                                                                        </form>
                                                                    </div>

                                                                </div>
                                                            </div>
                                                        </div>
                                                    <?php endif; ?>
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

                    <!-- Completed Orders Tab -->
                    <div class="tab-pane fade <?php echo htmlspecialchars($activeTab === "completedOrders" ? "show active" : ""); ?>" id="completed" role="tabpanel" aria-labelledby="completed-tab">

                        <div class="card shadow-sm border-0 mb-4">

                            <div class="card-header">

                                <h4 class="mb-3 mt-3"> 
                                    <i class="bi bi-bag-check-fill"></i>
                                    Completed Orders 
                                </h4>

                            </div>

                            <div class="card-body">

                                <h4 class="mb-4"> Completed Orders </h4>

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
                                                                                ot.*,
                                                                                at.* 
                                                                            FROM orders_table ot
                                                                            LEFT JOIN address_table at
                                                                            ON ot.delivery_address = at.address_id 
                                                                            WHERE ot.ordered_by = ? AND ot.order_status = 'Delivered'
                                                                            ORDER BY ot.delivered_at DESC");
                                                $getCompletedOrders->bind_param("s", $username);
                                                $getCompletedOrders->execute();

                                                $completedOrdersQueryResult = $getCompletedOrders->get_result();

                                                if($completedOrdersQueryResult->num_rows > 0) {
                                                    while($orderData = $completedOrdersQueryResult->fetch_array()) {
                                                        $orderId = htmlspecialchars($orderData["order_id"]);
                                                        $displayDeliveryAddress= htmlspecialchars($orderData["street"] . ", " . $orderData["barangay"]. ", " . $orderData["city_municipality"] . ", " . $orderData["province"]);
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
                                                                        <div class="card-header bg-light fw-bold">Delivery Address</div>
                                                                        <div class="card-body">
                                                                            <p class="mb-1"><?php echo $displayDeliveryAddress; ?></p>
                                                                            <p class="mb-0">
                                                                                <?php echo $phoneNumber; ?> | 
                                                                                <span class="text-muted"> Landmark: <?php echo $landmark; ?> </span>
                                                                            </p>
                                                                        </div>
                                                                    </div>

                                                                    <!-- Ordered Items -->
                                                                    <div class="card mb-4 shadow-sm">
                                                                        <div class="card-header bg-light fw-bold"> Ordered Items </div>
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

                                                                            while($orderItemData = $orderedOItemsResult->fetch_array()) {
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
                                                                        <div class="card-header bg-light fw-bold"> Notes </div>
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
                                                                                    switch($stepStatus){
                                                                                        case "Pending": echo "bi-cart-check-fill"; break;
                                                                                        case "Confirmed Order": echo "bi-check-circle"; break;
                                                                                        case "Preparing Order": echo "bi-clock-history"; break;
                                                                                        case "Out for Delivery": echo "bi-truck"; break;
                                                                                        case "Delivered": echo "bi-check-circle"; break;
                                                                                    } 
                                                                                ?> <?php echo $iconColor; ?> fs-3 mb-1"></i>
                                                                                <p class="small mb-0"><?php echo $stepName; ?></p>

                                                                                <?php if (!$isLast): ?>
                                                                                <div class="position-absolute top-50 start-100 translate-middle" style="width: 60px; height: 4px; background-color: <?php echo $lineColor; ?>;"></div>
                                                                                <?php endif; ?>
                                                                            </div>
                                                                            <?php $i++; endforeach; ?>
                                                                        </div>
                                                                    </div>

                                                                    <!-- Rider Info -->
                                                                    <?php if($orderData["delivered_by"] !== null):
                                                                        $getRiderData = $conn->prepare("SELECT * FROM users_table WHERE username = ?");
                                                                        $getRiderData->bind_param("s", $orderData["delivered_by"]);
                                                                        $getRiderData->execute();
                                                                        $riderQueryResult = $getRiderData->get_result();

                                                                        while($riderData = $riderQueryResult->fetch_object()):
                                                                            $riderImage = $riderData->profile_picture;
                                                                            if(empty($riderImage) || !file_exists($productPictureFolderPath . $riderImage)) {
                                                                                $riderImage = "default-profile-image.png";
                                                                            }
                                                                    ?>
                                                                    <div class="card mb-4 shadow-sm">
                                                                        <div class="card-header bg-light fw-bold"> Rider Information </div>
                                                                        <div class="card-body d-flex align-items-center gap-3">
                                                                            <img src="<?php echo htmlspecialchars($profilePictureFolderPath . $riderImage); ?>" alt="Rider Image" class="rounded-circle" width="60" height="60">
                                                                            <div>
                                                                                <div class="fw-bold"><?php echo htmlspecialchars($riderData->first_name . " " . $riderData->last_name); ?> </div>
                                                                                <small class="text-muted"> Contact: <?php echo htmlspecialchars($riderData->main_phone_number); ?> </small><br>
                                                                                <small class="text-muted"> Transport: <?php echo htmlspecialchars($orderData["transportation_type"]); ?> </small>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <?php endwhile; endif; ?>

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

                    <!-- Cancelled Orders Tab -->
                    <div class="tab-pane fade <?php echo htmlspecialchars($activeTab === "cancelledOrders" ? "show active" : ""); ?>" id="cancelled" role="tabpanel" aria-labelledby="cancelled-tab">

                        <div class="card shadow-sm border-0 mb-4">

                            <div class="card-header">

                                <h4 class="mb-3 mt-3"> 
                                    <i class="bi bi-bag-x-fill"></i>
                                    Cancelled Orders 
                                </h4>

                            </div>

                            <div class="card-body">

                                <div class="table-responsive">
                                    <table class="table align-middle dataTable userTable">
                                        <thead>
                                            <tr>
                                                <th> Order </th>
                                                <th> Date Cancelled </th>
                                                <th> Status </th>
                                                <th> Reason </th>
                                                <th> Order Again </th>
                                            </tr>
                                        </thead>

                                        <tbody>

                                            <?php
                                                $getCancelledOrders = $conn->prepare("SELECT 
                                                                                ot.*,
                                                                                at.*,
                                                                                co.*
                                                                            FROM orders_table ot
                                                                            LEFT JOIN address_table at
                                                                            ON ot.delivery_address = at.address_id 
                                                                            LEFT JOIN cancelled_orders_table co
                                                                            ON ot.order_id = co.order_id
                                                                            WHERE ot.ordered_by = ? AND ot.order_status = 'Cancelled'
                                                                            ORDER BY co.cancelled_at DESC");
                                                $getCancelledOrders->bind_param("s", $username);
                                                $getCancelledOrders->execute();

                                                $cancelledOrdersQueryResult = $getCancelledOrders->get_result();

                                                if($cancelledOrdersQueryResult->num_rows > 0) {
                                                    while($orderData = $cancelledOrdersQueryResult->fetch_array()) {
                                                        $orderId = htmlspecialchars($orderData["order_id"]);
                                                        $displayDeliveryAddress= htmlspecialchars($orderData["street"] . ", " . $orderData["barangay"]. ", " . $orderData["city_municipality"] . ", " . $orderData["province"]);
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
                                                            <div class="d-flex align-items-center gap-1">

                                                                <a href="#" class="btn btn-sm btn-outline-primary"
                                                                    data-bs-toggle="modal"
                                                                    data-bs-target="#view-cancelled-order-<?php echo $orderId; ?>" title="View Order Details">
                                                                    <i class="bi bi-list-ul"></i>
                                                                </a>

                                                                <form action="home.php?page=checkoutAgain" method="POST">

                                                                    <input type="hidden" name="orderId" value="<?php echo $orderId; ?>">

                                                                    <button class="btn btn-outline-success btn-sm" title="Order Again" name="reCheckoutOrder">
                                                                        <i class="bi bi-arrow-repeat"></i>
                                                                    </button>
                                                                </form>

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
                                                                        <div class="card-header bg-light fw-bold">Delivery Address</div>
                                                                        <div class="card-body">
                                                                            <p class="mb-1"><?php echo $displayDeliveryAddress; ?></p>
                                                                            <p class="mb-0">
                                                                                <?php echo $phoneNumber; ?> | 
                                                                                <span class="text-muted"> Landmark: <?php echo $landmark; ?> </span>
                                                                            </p>
                                                                        </div>
                                                                    </div>

                                                                    <!-- Ordered Items -->
                                                                    <div class="card mb-4 shadow-sm">
                                                                        <div class="card-header bg-light fw-bold"> Ordered Items </div>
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

                                                                            while($orderItemData = $orderedOItemsResult->fetch_array()) {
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
                                                                        <div class="card-header bg-light fw-bold"> Notes </div>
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

                    <!-- Passwords Tab -->
                    <div class="tab-pane fade <?php echo htmlspecialchars($activeTab === "password" ? "show active" : ""); ?>" id="password" role="tabpanel" aria-labelledby="password-tab">

                        <div class="card shadow-sm border-0 mb-4">

                            <div class="card-header">

                                <h4 class="mb-3 mt-3"> 
                                    <i class="bi bi-shield-lock-fill"></i>
                                    Password Management 
                                </h4>

                            </div>

                            <div class="card-body">

                                <form action="../process/global/userUpdateProfile.php" method="POST" autocomplete="off">

                                    <div class="mb-3">
                                        <label class="form-label"> Current Password: </label>
                                        <input type="password" class="form-control password-input-field" placeholder="Current Password" name="currentPassword" required>
                                    </div>

                                    <h6 class="font_14 mt-3">
                                        New Password:
                                    </h6>

                                    <input
                                        class="form-control font_14 password-input-field"
                                        placeholder="Password"
                                        type="password"
                                        name="newPassword"
                                        required
                                        data-bs-toggle="tooltip"
                                        data-bs-html="true"
                                        data-bs-placement="bottom"
                                        data-bs-title='
													<span style="font-weight:bold;"> Your <b>Password</b> Must have:</span>
													<ul class="fw-bold mb-0" style="margin:0; padding-left:18px; list-style-type:disc;">
														<li>At least 1 uppercase letter</li>
														<li>At least 1 lowercase letter</li>
														<li>At least 1 digit</li>
														<li>At least 1 special character (!@#$%^&*)</li>
														<li>8-16 characters in total</li>
													</ul>
												'
                                        pattern="^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[!@#$%^&*])[A-Za-z\d!@#$%^&*]{8,16}$">

                                    <h6 class="font_14 mt-3">
                                        Confirm New Password:
                                    </h6>

                                    <input class="form-control font_14 password-input-field" placeholder="Confirm Password" type="password" name="confirmNewPassword" required>

                                    <div class="form-check mt-3 mb-3">
                                        <input class="form-check-input" type="checkbox" onclick="showPasswords()" id="toggle-passwords">
                                        <label class="form-check-label" for="toggle-passwords">
                                            Show Passwords
                                        </label>
                                    </div>

                                    <button type="submit" class="btn btn-warning" name="submitPasswordUpdate"> Update Password </button>

                                </form>

                            </div>

                        </div>

                    </div>

                    <!-- Activity Tab -->
                    <div class="tab-pane fade <?php echo htmlspecialchars($activeTab === "activity" ? "show active" : ""); ?>" id="activity" role="tabpanel" aria-labelledby="activity-tab">

                        <div class="card shadow-sm border-0 mb-4">

                            <div class="card-header">

                                <h4 class="mb-3 mt-3"> 
                                    <i class="bi bi-clock-history"></i>
                                    Activity Log 
                                </h4>

                            </div>

                            <div class="card-body">

                                <div class="table-responsive">

                                    <table class="table table-hover align-middle text-sm dataTable userTable">

                                        <thead class="table-light">

                                            <tr>
                                                <th> User </th>
                                                <th> Activity </th>
                                                <th> Activity Description </th>
                                                <th> Date </th>
                                            </tr>

                                        </thead>

                                        <tbody>

                                            <?php
                                            $getUserLogs = $conn->prepare("SELECT * FROM users_logs_table WHERE username = ? ORDER BY action_date DESC");
                                            $getUserLogs->bind_param("s", $username);
                                            $getUserLogs->execute();

                                            $logsQueryResult = $getUserLogs->get_result();

                                            while ($logData = $logsQueryResult->fetch_array()) {
                                            ?>
                                                <tr>
                                                    <td> You </td>
                                                    <td class="fw-bold"><?php echo htmlspecialchars($logData["action"]); ?></td>
                                                    <td> <?php echo htmlspecialchars($logData["action_description"]); ?> </td>
                                                    <td>
                                                        <?php echo htmlspecialchars(formatTimestamp($logData["action_date"])); ?>
                                                    </td>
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

                <!-- tab-content -->
            </div>
            <!-- Main Content -->

        </div>
        <!-- Row -->

    </div> <!-- Container -->

</section>

<!-- Add Address Modal (modal-lg) -->
<div class="modal fade" id="addAddressModal" tabindex="-1" aria-hidden="true">

    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">

        <div class="modal-content" style="height:90vh; display:flex; flex-direction:column;">

            <div class="modal-header bg-warning text-white">

                <h5 class="modal-title">
                    <i class="bi bi-geo-alt-fill me-2"></i>
                    Add New Address
                </h5>

                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>

            </div>

            <div class="modal-body p-0 flex-grow-1 d-flex flex-column">

                <div id="map" style="flex:1; min-height:200px;"></div>

                <div class="p-3 bg-light flex-shrink-0">

                    <form action="../process/global/userUpdateProfile.php" method="POST" autocomplete="off">

                        <div class="row g-3">

                            <input type="hidden" id="lat" readonly name="latitude" required>

                            <input type="hidden" id="lng" readonly name="longitude" required>

                            <div class="col-12">
                                <label> Phone Number: </label>
                                <input
                                    type="text"
                                    id="contactNumber"
                                    class="form-control"
                                    placeholder="Phone Number (e.g. +63 or 09)"
                                    name="phoneNumber"
                                    data-bs-toggle="tooltip"
                                    data-bs-html="true"
                                    data-bs-placement="bottom"
                                    data-bs-title='
									<span style="font-weight:bold;"> Your <b>Phone Number</b> Must:</span>
                                    <ul class="fw-bold mb-0" style="margin:0; padding-left:18px; list-style-type:disc;">
                                        <li>Start with +63 or 09</li>
                                        <li>Contain 10-11 digits</li>
                                        <li>Example: +639123456789 or 09123456789</li>
                                    </ul>
								'
                                    pattern="^(\+63\d{10}|09\d{9})$"
                                    required>
                            </div>

                            <div class="col-12">
                                <label> Street: </label>
                                <input type="text" id="street" class="form-control" placeholder="Street (e.g. Guzman Street)" name="street" required>
                            </div>

                            <div class="col-md-6">
                                <label> Barangay: </label>
                                <input type="text" id="barangay" class="form-control" placeholder="Barangay (e.g. Brgy. Tanza)" name="barangay" required>
                            </div>

                            <div class="col-md-6">
                                <label> City/Municipality: </label>
                                <input type="text" id="city" class="form-control" placeholder="City/Municipality (e.g. Iloilo City)" name="cityOrMunicipality" required>
                            </div>

                            <div class="col-md-6">
                                <label> Province: </label>
                                <input type="text" id="province" class="form-control" placeholder="Province (e.g. Iloilo)" name="province" required>
                            </div>

                            <div class="col-md-6">
                                <label> Country: </label>
                                <input type="text" id="country" class="form-control" name="country" readonly>
                            </div>

                            <div class="col-12">
                                <label> Landmark (Optional): </label>
                                <input type="text" id="landmark" class="form-control" placeholder="Landmark (e.g. Front of Public Market)" name="landmark">
                            </div>

                        </div>

                </div>

            </div>

            <div class="modal-footer border-0 pt-0 pb-3">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal"> Cancel </button>
                <button type="submit" class="btn btn-warning" id="saveAddressBtn" name="submitAddressDetails">
                    <i class="bi bi-save me-1"></i>
                    Save Address
                </button>
            </div>

            </form>
        </div>
    </div>
</div>

<!-- Script for Address -->
<script>
    let map = L.map('map');
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);
    let marker = L.marker([0, 0], {
        draggable: true
    }).addTo(map);

    function updateLocation(lat, lng) {
        marker.setLatLng([lat, lng]);
        document.getElementById('lat').value = lat.toFixed(6);
        document.getElementById('lng').value = lng.toFixed(6);
        fetch(`https://nominatim.openstreetmap.org/reverse?lat=${lat}&lon=${lng}&format=json`)
            .then(res => res.json())
            .then(data => {
                console.log(data);
                const addr = data.address || {};
                document.getElementById('street').value = (addr.house_number ? addr.house_number + ' ' : '') + (addr.road || addr.pedestrian || addr.residential || addr.neighbourhood || '');
                document.getElementById('barangay').value = addr.quarter || addr.suburb || addr.neighbourhood || '';
                document.getElementById('city').value = addr.city || addr.town || addr.village || '';
                document.getElementById('province').value = addr.state || '';
                document.getElementById('country').value = addr.country || '';
                document.getElementById('landmark').value = addr.attraction || addr.tourism || addr.leisure || '';
                marker.bindPopup(data.display_name || 'Address not found').openPopup();
            }).catch(err => console.log(err));
    }

    const defaultLat = 10.691165,
        defaultLng = 122.477265;
    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(
            pos => {
                map.setView([defaultLat, defaultLng], 30);
                updateLocation(defaultLat, defaultLng);
            },
            () => {
                map.setView([defaultLat, defaultLng], 30);
                updateLocation(defaultLat, defaultLng);
            }
        );
    } else {
        map.setView([defaultLat, defaultLng], 15);
        updateLocation(defaultLat, defaultLng);
    }

    map.on('click', e => updateLocation(e.latlng.lat, e.latlng.lng));
    marker.on('dragend', e => updateLocation(e.target.getLatLng().lat, e.target.getLatLng().lng));

    const addAddressModal = document.getElementById('addAddressModal');
    addAddressModal.addEventListener('shown.bs.modal', function() {
        map.invalidateSize();
    });
</script>