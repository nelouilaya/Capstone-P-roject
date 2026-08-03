<?php

    $update_profile = false;
    $update_photo = false;
    $update_password = false;

    $active_tab = "overview";

    if(isset($_GET["update-profile"]) && isset($_GET["update-profile"]) === true) {
        $active_tab = "profile";
    } 
    
    else if(isset($_GET["update-photo"]) && isset($_GET["update-photo"]) === true) {
        $active_tab = "photo";
    } 
    
    else if(isset($_GET["update-password"]) && isset($_GET["update-password"]) === true) {
        $active_tab = "password";
    }

?>

<!-- Main -->
<main id="main" class="main">

    <?php include_once "../includes/admin/titlepage.php"; ?>

    <!-- Details Main -->
    <section class="section profile">

        <div class="row">

            <div class="col-xl-4">

                <div class="card mb-2">
                    <div class="card-body profile-card pt-4 d-flex flex-column align-items-center">

                        <img
                            src="<?php echo htmlspecialchars($profilePictureFolderPath . $profilePicture); ?>"
                            alt="Profile Picture"
                            class="rounded-circle"
                            id="profile-preview"
                            width="110" height="110">

                        <h2> <?php echo htmlspecialchars($firstName . " " . $lastName); ?> </h2>
                        <h3> <?php echo htmlspecialchars($userType); ?> </h3>

                    </div>
                </div>

            </div>

            <div class="col-xl-8">

                <div class="card">
                    <div class="card-body pt-3">

                        <!-- Bordered Tabs -->
                        <ul class="nav nav-tabs nav-tabs-bordered">

                            <li class="nav-item">
                                <button class="nav-link <?php echo htmlspecialchars($active_tab === "overview" ? "active" : ""); ?>" data-bs-toggle="tab" data-bs-target="#profile-overview"> Profile Overview </button>
                            </li>

                            <li class="nav-item">
                                <button class="nav-link <?php echo htmlspecialchars($active_tab === "profile" ? "active" : ""); ?>" data-bs-toggle="tab" data-bs-target="#edit-information"> Edit Profile </button>
                            </li>

                            <li class="nav-item">
                                <button class="nav-link <?php echo htmlspecialchars($active_tab === "photo" ? "active" : ""); ?>" data-bs-toggle="tab" data-bs-target="#picture-edit"> Change Photo </button>
                            </li>

                            <li class="nav-item">
                                <button class="nav-link <?php echo htmlspecialchars($active_tab === "password" ? "active" : ""); ?>" data-bs-toggle="tab" data-bs-target="#change-password"> Change Password </button>
                            </li>

                        </ul>

                        <div class="tab-content pt-2">

                            <!-- Profile Overview -->
                            <div class="tab-pane fade <?php echo htmlspecialchars($active_tab === "overview" ? "show active" : ""); ?> profile-overview" id="profile-overview">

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
                                                    <p class="fw-semibold fs-6 mb-0"><?php echo htmlspecialchars($username); ?></p>
                                                </div>
                                            </div>

                                            <!-- First Name -->
                                            <div class="col-md-6">
                                                <div class="bg-light rounded-3 p-3 h-100">
                                                    <small class="text-muted">First Name</small>
                                                    <p class="fw-semibold fs-6 mb-0"><?php echo htmlspecialchars($firstName); ?></p>
                                                </div>
                                            </div>

                                            <!-- Middle Name -->
                                            <div class="col-md-6">
                                                <div class="bg-light rounded-3 p-3 h-100">
                                                    <small class="text-muted">Middle Name</small>
                                                    <p class="fw-semibold fs-6 mb-0"><?php echo htmlspecialchars($middleName); ?></p>
                                                </div>
                                            </div>

                                            <!-- Last Name -->
                                            <div class="col-md-6">
                                                <div class="bg-light rounded-3 p-3 h-100">
                                                    <small class="text-muted">Last Name</small>
                                                    <p class="fw-semibold fs-6 mb-0"><?php echo htmlspecialchars($lastName); ?></p>
                                                </div>
                                            </div>

                                            <!-- Address -->
                                            <div class="col-md-6">
                                                <div class="bg-light rounded-3 p-3 h-100">
                                                    <small class="text-muted">Gender</small>
                                                    <p class="fw-semibold fs-6 mb-0"><?php echo htmlspecialchars($gender); ?></p>
                                                </div>
                                            </div>

                                            <!-- Phone Number -->
                                            <div class="col-md-6">
                                                <div class="bg-light rounded-3 p-3 h-100">
                                                    <small class="text-muted">Phone Number</small>
                                                    <p class="fw-semibold fs-6 mb-0"><?php echo htmlspecialchars($mainPhoneNumber); ?></p>
                                                </div>
                                            </div>

                                            <!-- Email Address -->
                                            <div class="col-md-6">
                                                <div class="bg-light rounded-3 p-3 h-100">
                                                    <small class="text-muted">Email Address</small>
                                                    <p class="fw-semibold fs-6 mb-0"><?php echo htmlspecialchars($emailAddress); ?></p>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                </div>

                            </div>
                            <!-- End Profile Overview -->

                            <!-- Edit Infromation -->
                            <div class="tab-pane fade <?php echo htmlspecialchars($active_tab === "profile" ? "show active" : ""); ?> pt-3" id="edit-information">

                                <h5 class="card-title"> Update Profile </h5>
                                <!-- Profile Edit Form -->
                                <form action="../process/global/userUpdateProfile.php" method="POST" class="custom-form">

                                    <div class="row mb-3">
                                        <label for="f-name" class="col-md-4 col-lg-3 col-form-label"> First Name: </label>
                                        <div class="col-md-8 col-lg-9">
                                            <input type="text" class="form-control" id="f-name" name="firstName" placeholder="First Name" value="<?php echo htmlspecialchars($firstName); ?>" required>
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label for="m-name" class="col-md-4 col-lg-3 col-form-label"> Middle Name: </label>
                                        <div class="col-md-8 col-lg-9">
                                            <input type="text" class="form-control" id="m-name" name="middleName" placeholder="Middle Name (Optional)" value="<?php echo htmlspecialchars($middleName); ?>">
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label for="l-name" class="col-md-4 col-lg-3 col-form-label"> Last Name: </label>
                                        <div class="col-md-8 col-lg-9">
                                            <input type="text" class="form-control" id="l-name" name="lastName" placeholder="Last Name" value="<?php echo htmlspecialchars($lastName); ?>" required>
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label for="gend" class="col-md-4 col-lg-3 col-form-label"> Gender: </label>
                                        <div class="col-md-8 col-lg-9">
                                            <select class="form-select" name="gender" id="gend" required style="height: 40px;">
                                                <option value="Male" <?php echo htmlspecialchars($gender === "Male" ? "selected" : ""); ?>> Male </option>
                                                <option value="Female" <?php echo htmlspecialchars($gender === "Female" ? "selected" : ""); ?>> Female </option>
                                                <option value="Others" <?php echo htmlspecialchars($gender === "Others" ? "selected" : ""); ?>> Others </option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label for="contact" class="col-md-4 col-lg-3 col-form-label"> Phone Number: </label>
                                        <div class="col-md-8 col-lg-9">
                                            <input type="text" class="form-control" id="contact" name="mainPhoneNumber" placeholder="Phone Number" value="<?php echo htmlspecialchars($mainPhoneNumber); ?>" required>
                                        </div>
                                    </div>

                                    <div class="text-center">
                                        <button type="submit" class="btn btn-primary float-end custom-save-btn" name="submitUpdateProfile"> Save Changes </button>
                                    </div>
                                </form>
                                <!-- End Profile Edit Form -->

                            </div>
                            <!-- Edit Information End -->

                            <!-- Picture Edit -->
                            <div class="tab-pane fade <?php echo htmlspecialchars($active_tab === "photo" ? "show active" : ""); ?> pt-3" id="picture-edit">

                                <!-- Profile Edit Form -->
                                <form action="../process/global/userUpdateProfile.php" method="POST" enctype="multipart/form-data">

                                    <h5 class="card-title"> Change Profile Picture </h5>

                                    <div class="row mb-3">
                                        <label for="profile-image" class="col-md-4 col-lg-3 col-form-label"> Profile Image </label>

                                        <div class="col-md-8 col-lg-9">

                                            <img
                                                id="imagePreview"
                                                src="<?php echo htmlspecialchars($profilePictureFolderPath . $profilePicture); ?>"
                                                alt="Profile Picture"
                                                width="110" height="110">

                                            <div class="pt-2">

                                                <label for="imageInput" style="color: white;" class="btn btn-primary btn-sm custom-save-btn" title="Upload new profile image">
                                                    <i class="bi bi-upload"></i>
                                                </label>

                                                <input type="file" style="display: none;" id="imageInput" accept="image/*" name="profilePicture" required>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="text-center">
                                        <button type="submit" name="submitProfilePicture" class="btn btn-primary float-end custom-save-btn"> Update Photo </button>
                                    </div>
                                </form><!-- End Profile Edit Form -->

                            </div>
                            <!-- End Picture Edit -->

                            <!-- Change Password -->
                            <div class="tab-pane fade <?php echo htmlspecialchars($active_tab === "password" ? "show active" : ""); ?> p-0" id="change-password">

                                <h5 class="card-title"> Change Password </h5>

                                <!-- Change Password Form -->
                                <form action="../process/global/userUpdateProfile.php" method="POST" class="custom-form">

                                    <div class="row mb-3">
                                        <label for="curr-password" class="col-md-4 col-lg-3 col-form-label"> Current Password: </label>
                                        <div class="col-md-8 col-lg-9">
                                            <input type="password" class="form-control password-input-field" id="curr-password" name="currentPassword" placeholder="Current Password" required>
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label for="new-pword" class="col-md-4 col-lg-3 col-form-label"> New Password: </label>
                                        <div class="col-md-8 col-lg-9">
                                            <input 
                                            type="password" 
                                            class="form-control password-input-field" 
                                            id="new-pword" name="newPassword" 
                                            placeholder="New Password" 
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
                                            pattern="^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[!@#$%^&*])[A-Za-z\d!@#$%^&*]{8,16}$"
                                            required>
                                        </div>
                                    </div>

                                    <div class="row mb-1">
                                        <label for="conf-new-pword" class="col-md-4 col-lg-3 col-form-label"> Confirm New Password: </label>
                                        <div class="col-md-8 col-lg-9">
                                            <input type="password" class="form-control password-input-field" id="conf-new-pword" name="confirmNewPassword" placeholder="Confirm New Password" required>
                                        </div>
                                     </div>

                                    <div class="form-check mb-3">
                                        <input class="form-check-input border border-secondary" type="checkbox" id="toggle-passwords" onclick="showPasswords()">

                                        <label class="form-check-label" for="toggle-passwords">
                                            Show Passwords
                                        </label>

                                    </div>

                                    <div class="text-center">
                                        <button type="submit" class="btn btn-primary float-end custom-save-btn" name="submitPasswordUpdate"> Change Password </button>
                                    </div>
                                </form>
                                <!-- End Change Password Form -->

                            </div>
                            <!-- Change Password End -->

                        </div>

                    </div>
                </div>

            </div>
            
        </div>

    </section>

</main>