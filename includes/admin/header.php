<header id="header" class="header fixed-top d-flex align-items-center">

    <div class="d-flex align-items-center justify-content-between">
        <a href="home.php" class="logo d-flex align-items-center brand">
            <span style="color: #35C8DA">Gr</span><span style="color: #FAD70B">oo</span><span style="color: #35C8DA">ve</span>
            <span style="color: #35C8DA">Monkey</span>
        </a>
        <i class="bi bi-list toggle-sidebar-btn"></i>
    </div>

    <nav class="header-nav ms-auto">
        <ul class="d-flex align-items-center">

            <li class="nav-item dropdown pe-3">

                <a class="nav-link nav-profile d-flex align-items-center pe-0" href="#" data-bs-toggle="dropdown">
                    <img src="<?php echo htmlspecialchars($profilePictureFolderPath . $profilePicture); ?>" alt="Profile Pcitre" class="rounded-circle" width="45" height="45">
                    <span class="d-none d-md-block dropdown-toggle ps-2"> 
                        <?php echo htmlspecialchars($firstName . " " . $lastName); ?> 
                    </span>
                </a><!-- End Profile Iamge Icon -->

                <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow profile">
                    <li class="dropdown-header">
                        <h6> <?php echo htmlspecialchars($firstName . " " . $lastName); ?> </h6>
                        <span> <?php echo htmlspecialchars($userType); ?> </span>
                    </li>
                    <li>
                        <hr class="dropdown-divider">
                    </li>

                    <li>
                        <a class="dropdown-item d-flex align-items-center" href="home.php?page=profile">
                            <i class="bi bi-person-fill"></i>
                            <span> Profile </span>
                        </a>
                    </li>

                    <li>
                        <hr class="dropdown-divider">
                    </li>

                    <li>
                        <a class="dropdown-item d-flex align-items-center" href="../logout.php">
                            <i class="bi bi-box-arrow-right"></i>
                            <span> Logout </span>
                        </a>
                    </li>

                </ul>
            </li>
        </ul>
    </nav>

</header>