<section id="header">

    <nav class="navbar navbar-expand-md navbar-light bg-white shadow_box" id="navbar_sticky">

        <div class="container-xl">

            <!-- Restaurant Name -->
            <a class="text-black p-0 navbar-brand fw-bold stroke-text" href="index.php">

                <img src="assets/global/images/gmb-logo-small.png" alt="company Logo" width="110" height="80">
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
                        <a class="nav-link <?php echo htmlspecialchars($pageName === "main" ? "active" : ""); ?>" href="index.php?page=main"> Home </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link <?php echo htmlspecialchars($pageName === "about" ? "active" : ""); ?>" href="index.php?page=about"> About </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link <?php echo htmlspecialchars($pageName === "menu" || $pageName === "menu-details" ? "active" : ""); ?>" href="index.php?page=menu"> Our Menu </a>
                    </li>

                </ul>

                <ul class="navbar-nav mb-0 ms-auto">

                    <!-- Login/Register -->
                    <li class="nav-item dropdown">

                        <a class="nav-link dropdown-toggle dropdown_search nav_hide fs-5" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false" data-bs-auto-close="outside" title="Login/Register">
                            <i class="bi bi-person-fill"></i>
                        </a>

                        <ul class="dropdown-menu drop_2 drop_3 p-3" aria-labelledby="navbarDropdown">

                            <li>

                                <!-- Login Form -->
                                <div id="loginForm">
                                    <h6> Login </h6>

                                    <form id="userLoginForm" autocomplete="off" action="process/global/user-auth.php" method="POST" class="mt-1">

                                        <h6 class="font_14 mt-3">
                                            Username
                                            <span class="col_yell">*</span>
                                        </h6>

                                        <input class="form-control font_14" placeholder="Username" type="text" name="username" required>

                                        <h6 class="font_14 mt-3">
                                            Password
                                            <span class="col_yell">*</span>
                                        </h6>

                                        <input class="form-control font_14 password-input-field" placeholder="Password" type="password" name="password" required>

                                        <div class="font_14 mt-3 d-flex align-items-center justify-content-between">
                                            <div class="d-flex align-items-center gap-1">
                                                <input type="checkbox" onclick="showPasswords()" id="toggle-passwords">
                                                <label for="toggle-passwords">
                                                    Show Password
                                                </label>
                                            </div>

                                            <div>
                                                <a href="" class="col_yell" id="showForgotPasswordForm">
                                                    Forgot Password?
                                                </a>
                                            </div>
                                        </div>

                                        <h6 class="mt-3">
                                            <button type="submit" name="submitLoginCredentials" class="btn btn-warning w-100">
                                                Login
                                            </button>
                                        </h6>

                                    </form>

                                    <h6 class="mb-0 text-end">
                                        <a href="#" class="col_yell" id="showRegisterForm">
                                            Create Account
                                        </a>
                                    </h6>
                                </div>
                                <!-- Login Form -->

                                <!-- Register Form -->
                                <div id="registerForm" style="display: none;">

                                    <h6> Create Account </h6>

                                    <form id="userRegisterForm" autocomplete="off" action="process/global/user-auth.php" method="POST" class="mt-1">

                                        <div class="col-lg-12">

                                            <div class="row">
                                                <!-- First Name -->
                                                <div class="col-lg-6 col-md-12">
                                                    <h6 class="font_14 mt-3">
                                                        First Name <span class="col_yell">*</span>
                                                    </h6>
                                                    <input class="form-control font_14" placeholder="First Name" type="text" name="firstName" required>
                                                </div>

                                                <!-- Last Name -->
                                                <div class="col-lg-6 col-md-12">
                                                    <h6 class="font_14 mt-3">
                                                        Last Name <span class="col_yell">*</span>
                                                    </h6>
                                                    <input class="form-control font_14" placeholder="Last Name" type="text" name="lastName" required>
                                                </div>
                                            </div>
                                        </div>

                                        <h6 class="font_14 mt-3">
                                            Username
                                            <span class="col_yell">*</span>
                                        </h6>

                                        <input
                                            class="form-control font_14"
                                            placeholder="Username"
                                            type="text"
                                            name="username"
                                            required
                                            data-bs-toggle="tooltip"
                                            data-bs-html="true"
                                            data-bs-placement="bottom"
                                            data-bs-title='
													<span style="font-weight: bold;">Your <b>Username</b> Must have:</span>
													<ul class="fw-bold mb-0"style="margin:0; padding-left: 18px; list-style-type: disc;">
														<li>At least 1 capital letter</li>
														<li>At least 1 digit</li>
														<li>8-16 characters</li>
													</ul>
												'
                                            pattern="^(?=.*[A-Z])(?=.*\d)[A-Za-z\d]{8,16}$">

                                        <h6 class="font_14 mt-3">
                                            Email Address
                                            <span class="col_yell">*</span>
                                        </h6>

                                        <input class="form-control font_14" placeholder="Email Address" type="email" name="emailAddress" required>

                                        <h6 class="font_14 mt-3">
                                            Password
                                            <span class="col_yell">*</span>
                                        </h6>

                                        <input
                                            class="form-control font_14 password-input-field"
                                            placeholder="Password"
                                            type="password"
                                            name="password"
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
                                            Confirm Password
                                            <span class="col_yell">*</span>
                                        </h6>

                                        <input class="form-control font_14 password-input-field" placeholder="Confirm Password" type="password" name="confirmPassword" required>

                                        <div class="font_14 mt-3 d-flex align-items-center">

                                            <div class="d-flex align-items-center gap-1">
                                                <input type="checkbox" onclick="showPasswords()" id="toggle-passwords">
                                                <label for="toggle-passwords">
                                                    Show Passwords
                                                </label>
                                            </div>

                                        </div>

                                        <h6 class="mt-3">
                                            <button class="btn btn-warning w-100" type="submit" name="submitRegistrationCredentials">
                                                Create Account
                                            </button>
                                        </h6>

                                    </form>

                                    <h6 class="mb-0 text-end">
                                        Already have an account?
                                        <a href="#" class="col_yell" id="showLoginFormFromRegister">
                                            Login
                                        </a>
                                    </h6>
                                </div>
                                <!-- Register Form -->

                                <!-- Forgot Password Form -->
                                <div id="forgotPasswordForm" style="display: none;">
                                    <h6> Forgot Password </h6>

                                    <form id="forgotPasswordForm" autocomplete="off" action="process/global/user-auth.php" method="POST" class="mt-1">

                                        <h6 class="font_14 mt-3">
                                            Username
                                            <span class="col_yell">*</span>
                                        </h6>

                                        <input class="form-control font_14" placeholder="Username" type="text" name="username" required>

                                        <h6 class="font_14 mt-3">
                                            Email Address
                                            <span class="col_yell">*</span>
                                        </h6>

                                        <input class="form-control font_14" placeholder="Email Address" type="email" name="emailAddress" required>

                                        <h6 class="mt-3">
                                            <button class="btn btn-warning w-100" type="submit" name="submitResetCredentials">
                                                Reset Password
                                            </button>
                                        </h6>

                                    </form>

                                    <h6 class="mb-0 text-end">
                                        <a href="#" class="col_yell" id="showLoginForm">
                                            Login
                                        </a>
                                    </h6>
                                </div>
                                <!-- Forgot Password Form -->

                            </li>

                        </ul>

                    </li>
                    <!-- Login/Register -->

                </ul>

            </div>
            <!-- includes/nav-bar -->

        </div>

    </nav>

</section>