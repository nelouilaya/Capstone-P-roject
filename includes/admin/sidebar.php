<aside id="sidebar" class="sidebar">

    <ul class="sidebar-nav" id="sidebar-nav">

        <li class="nav-item">
            <a class="nav-link <?php echo htmlspecialchars($pageName !== "dashboard" ? "collapsed" : ""); ?>" href="home.php">
                <i class="bi bi-grid-fill"></i>
                <span> Dashboard </span>
            </a>
        </li>

        <?php if($userType === "Admin"): ?>
        <li class="nav-item">

            <?php
                $accountPages = [
                    "add-user",
                    "user-accounts", "user-details",
                    "customer-accounts", "customer-details"
                ];

                $accountPageActive = in_array($pageName, $accountPages);
            ?>

            <a class="nav-link <?php echo htmlspecialchars($accountPageActive ? "" : "collapsed"); ?>" data-bs-target="#usersNav" data-bs-toggle="collapse" href="#">
                <i class="bi bi-people-fill"></i><span> Accounts </span><i class="bi bi-chevron-down ms-auto"></i>
            </a>

            <ul id="usersNav" class="nav-content collapse <?php echo htmlspecialchars($accountPageActive ? "show" : ""); ?>" data-bs-parent="#sidebar-nav">

                <li class="<?php echo htmlspecialchars($pageName === "add-user" ? "active-page" : ""); ?>">
                    <a href="home.php?page=add-user">
                        <i class="bi bi-person-plus fs-6"></i>
                        <span> Add Account </span>
                    </a>
                </li>

                <li class="<?php echo htmlspecialchars($pageName === "user-accounts" || $pageName === "user-details" ? "active-page" : ""); ?>">
                    <a href="home.php?page=user-accounts">
                        <i class="bi bi-person-badge fs-6"></i>
                        <span> User Accounts </span>
                    </a>
                </li>

                <li class="<?php echo htmlspecialchars($pageName === "customer-accounts" || $pageName === "customer-details" ? "active-page" : ""); ?>">
                    <a href="home.php?page=customer-accounts">
                        <i class="bi bi-person-check fs-6"></i>
                        <span> Customers Accounts </span>
                    </a>
                </li>

            </ul>
        </li>
        <?php endif;?>

        <li class="nav-item">

            <?php
                $inventoryPages = [
                    "add-product",
                    "add-category",
                    "add-ingredients",
                    "products-list", "edit-product",
                    "categories", "edit-category",
                    "ingredients-list", "edit-ingredient"
                ];

                $inventoryPageActive = in_array($pageName, $inventoryPages);
            ?>

            <a class="nav-link <?php echo htmlspecialchars($inventoryPageActive ? "" : "collapsed"); ?>" data-bs-target="#inventoryNav" data-bs-toggle="collapse" href="#">
                <i class="bi bi-box-seam-fill"></i><span> Inventory </span><i class="bi bi-chevron-down ms-auto"></i>
            </a>

            <ul id="inventoryNav" class="nav-content collapse <?php echo htmlspecialchars($inventoryPageActive ? "show" : ""); ?>" data-bs-parent="#sidebar-nav">

                <?php if($userType === "Admin"): ?>
                <li class="<?php echo htmlspecialchars($pageName === "add-product" ? "active-page" : ""); ?>">
                    <a href="home.php?page=add-product">
                        <i class="bi bi-plus-square fs-6"></i>
                        <span> Add Product </span>
                    </a>
                </li>

                <li class="<?php echo htmlspecialchars($pageName === "add-category" ? "active-page" : ""); ?>">
                    <a href="home.php?page=add-category">
                        <i class="bi bi-folder-plus fs-6"></i>
                        <span> Add Product Category </span>
                    </a>
                </li>

                <li class="<?php echo htmlspecialchars($pageName === "add-ingredients" ? "active-page" : ""); ?>">
                    <a href="home.php?page=add-ingredients">
                        <i class="bi bi-bag-plus fs-6"></i>
                        <span> Add Product Ingredients </span>
                    </a>
                </li>
                <?php endif; ?>

                <li class="<?php echo htmlspecialchars($pageName === "products-list" || $pageName === "edit-product" ? "active-page" : ""); ?>">
                    <a href="home.php?page=products-list">
                        <i class="bi bi-card-list fs-6"></i>
                        <span> Products List </span>
                    </a>
                </li>

                <li class="<?php echo htmlspecialchars($pageName === "categories" || $pageName === "edit-category" ? "active-page" : ""); ?>">
                    <a href="home.php?page=categories">
                        <i class="bi bi-folder2-open fs-6"></i>
                        <span> Product Categories </span>
                    </a>
                </li>

                <li class="<?php echo htmlspecialchars($pageName === "ingredients-list" || $pageName === "edit-ingredient" ? "active-page" : ""); ?>">
                    <a href="home.php?page=ingredients-list">
                        <i class="bi bi-basket3 fs-6"></i>
                        <span> Ingredients List </span>
                    </a>
                </li>

            </ul>
        </li>

        <li class="nav-item">

            <?php
                $ordersPages = [
                    "current-orders", "order-details",
                    "completed-orders",
                    "cancelled-orders",
                ];

                $ordersPageActive = in_array($pageName, $ordersPages);
            ?>

            <a class="nav-link <?php echo htmlspecialchars($ordersPageActive ? "" : "collapsed"); ?>" data-bs-target="#ordersNav" data-bs-toggle="collapse" href="#">
                <i class="bi bi-basket-fill"></i>
                <span> Orders </span>

                <?php if($activeOrders > 0): ?>
                    <span class="badge bg-warning border rounded-circle mx-2">
                        <?php echo htmlspecialchars($activeOrders); ?>
                    </span>
                <?php endif; ?>
                <i class="bi bi-chevron-down ms-auto"></i>
            </a>

            <ul id="ordersNav" class="nav-content collapse <?php echo htmlspecialchars($ordersPageActive ? "show" : ""); ?>" data-bs-parent="#sidebar-nav">

                <li class="<?php echo htmlspecialchars($pageName === "current-orders" || $pageName === "order-details" ? "active-page" : ""); ?>">
                    <a href="home.php?page=current-orders">
                        <i class="bi bi-clock-history fs-6"></i>
                        <span> Current Orders </span> 

                        <?php if($activeOrders > 0): ?>
                            <span class="badge bg-warning border rounded-circle mx-2">
                                <?php echo htmlspecialchars($activeOrders); ?>
                            </span>
                        <?php endif; ?>
                    </a>
                </li>

                <li class="<?php echo htmlspecialchars($pageName === "completed-orders" ? "active-page" : ""); ?>">
                    <a href="home.php?page=completed-orders">
                        <i class="bi bi-check-circle fs-6"></i>
                        <span> Completed Orders </span>
                    </a>
                </li>

                <li class="<?php echo htmlspecialchars($pageName === "cancelled-orders" ? "active-page" : ""); ?>">
                    <a href="home.php?page=cancelled-orders">
                        <i class="bi bi-x-circle fs-6"></i>
                        <span> Cancelled Orders </span>
                    </a>
                </li>

            </ul>
        </li>

        <?php if($userType === "Admin"): ?>
        <li class="nav-item">

            <?php
                $reportsPage = [
                    "sales", "revenue"
                ];

                $reportsPageActive = in_array($pageName, $reportsPage);
            ?>

            <a class="nav-link <?php echo htmlspecialchars($reportsPageActive ? "" : "collapsed"); ?>" data-bs-target="#reportsNav" data-bs-toggle="collapse" href="#">
                <i class="bi bi-graph-up"></i><span> Reports </span><i class="bi bi-chevron-down ms-auto"></i>
            </a>

            <ul id="reportsNav" class="nav-content collapse <?php echo htmlspecialchars($reportsPageActive ? "show" : ""); ?>" data-bs-parent="#sidebar-nav">

                <li class="<?php echo htmlspecialchars($pageName === "sales" ? "active-page" : ""); ?>">
                    <a href="home.php?page=sales">
                        <i class="bi bi-bag-check fs-6"></i>
                        <span> Sales </span>
                    </a>
                </li>

                <li class="<?php echo htmlspecialchars($pageName === "revenue" ? "active-page" : ""); ?>">
                    <a href="home.php?page=revenue">
                        <i class="bi bi-cash-stack fs-6"></i>
                        <span> Revenue </span>
                    </a>
                </li>

            </ul>
        </li>
        <?php endif; ?>

        <li class="nav-item">

            <?php
                $logsPages = [
                    "user-logs",
                    "customer-logs",
                ];

                $logPageActive = in_array($pageName, $logsPages);
            ?>

            <a class="nav-link <?php echo htmlspecialchars($logPageActive ? "" : "collapsed"); ?>" data-bs-target="#logsNav" data-bs-toggle="collapse" href="#">
                <i class="bi bi-clipboard-check-fill"></i><span> Activty Logs </span><i class="bi bi-chevron-down ms-auto"></i>
            </a>

            <ul id="logsNav" class="nav-content collapse <?php echo htmlspecialchars($logPageActive ? "show" : ""); ?>" data-bs-parent="#sidebar-nav">

                <li class="<?php echo htmlspecialchars($pageName === "user-logs" ? "active-page" : ""); ?>">
                    <a href="home.php?page=user-logs">
                        <i class="bi bi-person-lines-fill fs-6"></i>
                        <span> User Logs </span>
                    </a>
                </li>

                <?php if($userType === "Admin"): ?>
                <li class="<?php echo htmlspecialchars($pageName === "customer-logs" ? "active-page" : ""); ?>">
                    <a href="home.php?page=customer-logs">
                        <i class="bi bi-people fs-6"></i>
                        <span> Customer Logs </span>
                    </a>
                </li>
                <?php endif; ?>

            </ul>
            
        </li>

        <li class="nav-heading"> Profile </li>

        <li class="nav-item">
            <a class="nav-link <?php echo htmlspecialchars($pageName === "profile" ? "" : "collapsed"); ?>" href="home.php?page=profile">
                <i class="bi bi-person"></i>
                <span> Profile </span>
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link collapsed" href="../logout.php">
                <i class="bi bi-box-arrow-left"></i>
                <span> Logout </span>
            </a>
        </li>

    </ul>

</aside>