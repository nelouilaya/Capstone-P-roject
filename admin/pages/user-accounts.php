<?php
    checkAccess($userType);
?>

<div class="main" id="main">
    <?php
        include_once "../includes/admin/titlepage.php";
    ?>

    <section class="section">

        <div class="row">
            
            <div class="col-lg-12">

                <div class="card shadow-sm border-0 mb-4">

                    <div class="card-body p-4">

                        <div class="d-flex align-items-center mb-3">
                            <div class="bg-warning rounded-circle me-3 d-flex align-items-center justify-content-center shadow-sm" style="width: 40px; height: 40px;">
                                <i class="bi bi-person-badge text-white fs-5"></i>
                            </div>

                            <div>
                                <h4 class="fw-bold mb-0"> <?php echo htmlspecialchars($pageTitles[$pageName]); ?> </h4>
                                <small class="text-muted"> List of added users. </small>
                            </div>

                        </div>
 

                        <div class="table-responsive">
                            <table class="table align-middle datatable userTable">

                                <thead>

                                    <tr>
                                        <th> Photo </th>
                                        <th> Name </th>
                                        <th> Email Address </th>
                                        <th> Role </th>
                                        <th> Options </th>
                                    </tr>

                                </thead>

                                <tbody>

                                    <?php
                                        $getUsersList = $conn->prepare("SELECT 
                                                                            *
                                                                        FROM users_table
                                                                        WHERE user_type != 'Customer'
                                                                        AND username != ?
                                                                        ORDER BY FIELD(user_type, 'Admin', 'Staff', 'Rider'), created_at DESC
                                                                        ");
                                        $getUsersList->bind_param("s", $loggedInUser);
                                        $getUsersList->execute();

                                        $usersQueryResult = $getUsersList->get_result();

                                        while($userData = $usersQueryResult->fetch_array()) {
                                            $userImage = $userData["profile_picture"];

                                            if(empty($userImage) || $userImage === null || !file_exists($profilePictureFolderPath . $userImage)) {
                                                $userImage = "default-profile-image.png";
                                            }
                                    ?>

                                        <tr>
                                            <td>
                                                <img src="<?php echo htmlspecialchars($profilePictureFolderPath . $userImage); ?>" alt="User Image" width="100" height="100">
                                            </td>

                                            <td class="fw-bold">
                                                <?php echo htmlspecialchars($userData["first_name"] . " " . $userData["last_name"]); ?>
                                            </td>

                                            <td class="fw-bold">
                                                <?php echo htmlspecialchars($userData["email_address"]); ?>
                                            </td>

                                            <td>
                                                <?php echo htmlspecialchars($userData["user_type"]); ?>
                                            </td>

                                            <td>
                                                
                                                <div class="d-flex justify-content-center gap-1">

                                                    <a href="home.php?page=user-details&username=<?php echo htmlspecialchars(base64_encode($userData["username"])); ?>" class="btn btn-sm btn-outline-primary" title="Edit Product">
                                                        <i class="bi bi-info-lg"></i>
                                                    </a>

                                                    <form action="../process/admin/userManagement.php" method="POST" id="deleteUserForm">

                                                        <input type="hidden" name="deleteUser" value="1">
                                                        <input type="hidden" name="user" value="<?php echo htmlspecialchars($userData["first_name"] . " " . $userData["last_name"]); ?>">
                                                        <input type="hidden" name="deleteUsername" value="<?php echo htmlspecialchars(base64_encode($userData["username"])); ?>">

                                                        <button
                                                            class="btn btn-outline-danger btn-sm"
                                                            type="submit"
                                                            onclick="confirmAction(
                                                                event,
                                                                this.form,
                                                                'deleteUserForm',
                                                                'Delete User?',
                                                                'question',
                                                                'Are you sure you want to delete this user?',
                                                                'Delete User',
                                                                '#dc3545'
                                                            )"
                                                            title="Delete User">
                                                            <i class="bi bi-trash"></i>
                                                        </button>

                                                    </form>

                                                </div>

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

    </section>

</div>