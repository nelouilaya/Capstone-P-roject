<?php
    require_once "config/conn.php";
    require_once "config/validators.php";
    require_once "config/sweetAlert.php";
    require_once "config/formatter.php";


    if(!isset($_GET["reset-password-token"])) {
        header("Location: index.php");
        exit();
    }

    else {
        $resetPasswordToken = sanitizeCredentials($_GET["reset-password-token"]);

        $validateToken = $conn->prepare("SELECT * FROM users_table WHERE reset_password_token = ? LIMIT 1");
        $validateToken->bind_param("s", $resetPasswordToken);
        $validateToken->execute();

        $queryResult = $validateToken->get_result();

        if($queryResult->num_rows === 1) {
            $tokenDetails = $queryResult->fetch_object();

            if(strtotime($tokenDetails->reset_token_expiry) > time()) {
                $username = $tokenDetails->username;
                $fullName = $tokenDetails->first_name . " " . $tokenDetails->last_name;
                $tokenExpiry = $tokenDetails->reset_token_expiry;
            }

            else {
                notification("error", "Invalid Token", "Invalid or expired token! Please try again.");
                header("Location: index.php");
                exit();
            }
        }

        else {
            notification("error", "Invalid Token", "Invalid token! Please try again.");
            header("Location: index.php");
            exit();
        }
    }
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>
        Groove Monkey Bistro: Reset Password
    </title>

    <!-- Favicon -->
    <link rel="shortcut icon" type="image-x-icon" href="assets/global/images/gmb-logo.png">

    <!-- CSS -->
    <link href="assets/users/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/users/css/font-awesome.min.css" rel="stylesheet">
    <link href="assets/users/css/global.css" rel="stylesheet">
    <link href="assets/users/css/index.css" rel="stylesheet">

    <!-- Bootstrap 5 Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Rubik&display=swap" rel="stylesheet">
</head>

<body>

    <!-- Header -->
    <section id="header">
        <nav class="navbar navbar-expand-md navbar-light bg-white shadow_box" id="navbar_sticky">
            <div class="container-xl">
                <a class="text-black p-0 navbar-brand fw-bold stroke-text" href="#">
                    <img src="assets/global/images/gmb-logo-small.png" alt="company Logo" width="110" height="80">
                </a>
            </div>
        </nav>
    </section>
    <!-- End Header -->

    <!-- Reset Password Section -->
    <section id="reset-password" class="pt-5 pb-5 bg-light">
        <div class="container-xl">
            <div class="row justify-content-center">
                <div class="col-lg-5 col-md-8">
                    <div class="card shadow-sm border-0">
                        <div class="card-body p-4">

                            <h3 class="text-center mb-4">Reset Your Password</h3>

                            <p class="text-center text-muted mb-2">
                                Hello <strong><?php echo htmlspecialchars($fullName); ?></strong>, enter your new password below.
                            </p>

                            <p class="text-center text-muted mb-4">
                                This password reset link will expire on <strong><?php echo formatTimestamp($tokenExpiry); ?></strong>.
                            </p>

                            <form id="resetPasswordForm" method="POST" action="process/global/user-auth.php">

                                <input type="hidden" name="username" value="<?php echo htmlspecialchars($username); ?>">

                                <div class="mb-3">
                                    <label for="password" class="form-label"> New Password: </label>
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
                                        pattern="^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[!@#$%^&*])[A-Za-z\d!@#$%^&*]{8,16}$"
                                        >
                                </div>

                                <div class="mb-3">
                                    <label for="confirmPassword" class="form-label"> Confirm Password: </label>
                                    <input type="password" class="form-control password-input-field" id="confirmPassword" name="confirmNewPassword" placeholder="Confirm new password" required>
                                </div>

                                <div class="mb-3">
                                    <input type="checkbox" onclick="showPasswords()" id="toggle-passwords">
                                    <label for="toggle-passwords">
                                        Show Password
                                    </label>
                                </div>

                                <button type="submit" class="btn btn-warning w-100 text-uppercase fw-bold" name="submitPasswordCredentials"> 
                                    Reset Password 
                                </button>
                            </form>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </section>
    <!-- End Reset Password Section -->

    <!-- Scripts -->
    <script src="assets/users/js/bootstrap.bundle.min.js"></script>
    <script src="assets/global/js/show-passwords.js"></script>

    <!-- Tool Tips -->
	<script>
		document.addEventListener("DOMContentLoaded", function() {
			var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
			var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
				return new bootstrap.Tooltip(tooltipTriggerEl);
			});
		});
	</script>
</body>

</html>