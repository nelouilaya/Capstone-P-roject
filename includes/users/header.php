<?php
    $getCartCount = $conn->prepare("SELECT COUNT(*) AS 'cartCount' FROM carts_table WHERE added_by = ?");
    $getCartCount->bind_param("s", $username);
    $getCartCount->execute();

    $cartQueryResult = $getCartCount->get_result();
    $cartCount = $cartQueryResult->fetch_array()["cartCount"];

    $getWishlistCount = $conn->prepare("SELECT COUNT(*) AS 'wishlistCount' FROM wishlist_table WHERE added_by = ?");
    $getWishlistCount->bind_param("s", $username);
    $getWishlistCount->execute();

    $wishlistQueryResult = $getWishlistCount->get_result();
    $wishlistCount = $wishlistQueryResult->fetch_array()["wishlistCount"];

    $getActiveOrders = $conn->prepare("SELECT COUNT(*) as 'orders_count' FROM orders_table WHERE ordered_by = ? AND order_status NOT IN('Delivered', 'Cancelled')");
    $getActiveOrders->bind_param("s", $username);
    $getActiveOrders->execute();

    $activeOrdersResult = $getActiveOrders->get_result();
    $ordersCount =$activeOrdersResult->fetch_array()["orders_count"];

    $getUnreadInboxCount = $conn->prepare("SELECT COUNT(*) AS 'unread_messages' FROM inbox_table WHERE recipient = ? AND is_read = 0");
    $getUnreadInboxCount->bind_param("s", $username);
    $getUnreadInboxCount->execute();

    $unreadInboxResult = $getUnreadInboxCount->get_result();

    $unreadInboxCount = $unreadInboxResult->fetch_array()["unread_messages"];
?>

<section id="header">

    <nav class="navbar navbar-expand-md navbar-light bg-white shadow_box" id="navbar_sticky">

        <div class="container-xl">

            <!-- Restaurant Name -->
            <a class="text-black p-0 navbar-brand fw-bold stroke-text" href="home.php">

                <img src="../assets/global/images/gmb-logo-small.png" alt="company Logo" width="110" height="80">
                <!-- <span class="col_blue">Gr</span><span class="col_yell">oo</span><span class="col_blue">ve</span>
					<span class="col_blue">Monkey</span> -->

            </a>
            <!-- Restaurant Name -->

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- includes/nav-bar/ -->
            <div class="collapse navbar-collapse" id="navbarSupportedContent">

                <ul class="navbar-nav mb-0 nav_left">
                    <li class="nav-item">
                        <a class="nav-link <?php echo htmlspecialchars($pageName === "main" ? "active" : ""); ?>" href="home.php?page=main"> Home </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link <?php echo htmlspecialchars($pageName === "about" ? "active" : ""); ?>" href="home.php?page=about"> About </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link <?php echo htmlspecialchars($pageName === "menu" || $pageName === "menu-details" ? "active" : ""); ?>" href="home.php?page=menu"> Our Menu </a>
                    </li>

                </ul>

                <ul class="navbar-nav mb-0 ms-auto">

                    <!-- Cart (If User is logged In) -->
                    <li class="nav-item dropdown position-relative">

                        <span class="position-absolute top-50 start-50 mx-3 translate-middle badge rounded-pill bg-warning">
                            <?php echo htmlspecialchars($cartCount); ?>
                        </span>

                        <a class="nav-link dropdown-toggle drop_togn nav_hide fs-5 <?php echo htmlspecialchars($pageName === "cart" ? "active" : ""); ?>" href="home.php?page=cart" title="My Cart">
                            <i class="bi bi-basket-fill"></i>
                        </a>

                    </li>
                    <!-- Cart (If a user is logged in) -->

                    <!-- Wishlist (If User is logged In) -->
                    <li class="nav-item dropdown position-relative">

                        <span class="position-absolute top-50 start-50 mx-3 translate-middle badge rounded-pill bg-warning">
                            <?php echo htmlspecialchars($wishlistCount); ?>
                        </span>

                        <a class="nav-link dropdown-toggle drop_togn nav_hide fs-5 <?php echo htmlspecialchars($pageName === "wishlist" ? "active" : ""); ?>" href="home.php?page=wishlist" id="navbarDropdown" title="My Wishlist">
                            <i class="bi bi-heart-fill"></i>
                        </a>

                    </li>
                    <!-- Wishlist (If a user is logged in) -->

                    <!-- Inbox (If User is logged In) -->
                    <li class="nav-item dropdown position-relative">

                        <span class="position-absolute top-50 start-50 mx-3 translate-middle badge rounded-pill bg-warning">
                            <?php echo htmlspecialchars($unreadInboxCount); ?>
                        </span>

                        <a class="nav-link dropdown-toggle drop_togn nav_hide fs-5 <?php echo htmlspecialchars($pageName === "my-inbox" ? "active" : ""); ?>" href="home.php?page=profile&inboxTab=true" id="navbarDropdown" title="My Inbox">
                            <i class="bi bi-envelope-fill"></i>
                        </a>

                    </li>
                    <!-- Inbox (If a user is logged in) -->

                    
                    <li class="nav-item">

                        <a class="nav-link dropdown-toggle dropdown_search nav_hide fs-5 <?php echo htmlspecialchars($pageName === "profile" ? "active" : ""); ?>" href="home.php?page=profile" title="<?php echo htmlspecialchars($firstName. " " . $lastName); ?>">
                            <i class="bi bi-person-fill"></i> <span class="fs-6"><?php echo htmlspecialchars($firstName ?? "User"); ?></span>
                        </a>

                    </li>

                </ul>

            </div>
            <!-- includes/nav-bar -->

        </div>

    </nav>

</section>