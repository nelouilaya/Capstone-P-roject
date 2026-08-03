<aside id="sidebar" class="sidebar">

    <ul class="sidebar-nav" id="sidebar-nav">

        <li class="nav-item">
            <a class="nav-link <?php echo htmlspecialchars($pageName !== "dashboard" ? "collapsed" : ""); ?>" href="home.php">
                <i class="bi bi-grid-fill"></i>
                <span> Dashboard </span>
            </a>
        </li>

        <li class="nav-item">

            <?php
                $ordersPages = [
                    "current-orders", "order-details",
                    "completed-orders",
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

            </ul>
        </li>

        <li class="nav-item">

            <?php
                $logsPages = [
                    "user-logs",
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