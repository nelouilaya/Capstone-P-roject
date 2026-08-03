<?php
    checkAccess($userType);
    
    $usersUsername = isset($_GET["username"]) ? htmlspecialchars(base64_decode($_GET["username"])) : null;

    if(empty($usersUsername) || $usersUsername === null) {
        notification("error", "Invalid User", "Invalid user! Please try again.");
        header("Location: home.php?page=user-accounts");
        exit();
    }

    else {
        try {
            $conn->begin_transaction();

            $validateUser = $conn->prepare("SELECT * FROM users_table WHERE username = ? AND is_verified = 1 AND user_type != 'Customer' LIMIT 1");
            $validateUser->bind_param("s", $usersUsername);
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
                                                    <p class="fw-semibold fs-6 mb-0"><?php echo htmlspecialchars($usersUsername); ?></p>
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
                                                $showUserLogs->bind_param("s", $usersUsername);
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