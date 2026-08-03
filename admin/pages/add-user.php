<?php
    checkAccess($userType);
?>

<main class="id" id="main">

    <?php
        include_once "../includes/admin/titlepage.php";
    ?>

    <section class="section">
        <div class="row">
            <div class="col-lg-12">

                <div class="card shadow-sm border-0">
                    <div class="card-body p-4">

                        <div class="d-flex align-items-center mb-3">
                            <div class="bg-warning rounded-circle me-3 d-flex align-items-center justify-content-center shadow-sm" style="width: 40px; height: 40px;">
                                <i class="bi bi-plus-lg text-white fs-5"></i>
                            </div>

                            <div>
                                <h4 class="fw-bold mb-0"> Add New User </h4>
                                <small class="text-muted"> Create a new staff or rider account for your system. </small>
                            </div>

                        </div>
 
                        <p class="text-muted small">
                            Fill in the information below to add a new user to your platform.
                        </p>

                        <hr class="text-secondary opacity-25">

                        <form class="row g-4" action="../process/admin/userManagement.php" method="POST" autocomplete="off">

                            <div class="col-md-12 ps-md-5">

                                <div class="row">

                                    <div class="col-md-6 mb-3">

                                        <label for="firstName" class="form-label fw-bold text-secondary"> First Name: </label>                     
                                        <input type="text" class="form-control" id="firstName" name="firstName" placeholder="First Name" required>
                                        
                                    </div>

                                    <div class="col-md-6 mb-3">

                                        <label for="lastName" class="form-label fw-bold text-secondary"> Last Name: </label>                        
                                        <input type="text" class="form-control" id="lastName" name="lastName" placeholder="Last Name" required>
                                        
                                    </div>

                                    <div class="col-md-6 mb-3">

                                        <label for="username" class="form-label fw-bold text-secondary"> Username: </label>                        
                                        <input type="text" 
                                        class="form-control" 
                                        id="username" 
                                        name="username" 
                                        placeholder="Username" 
                                        class="form-control font_14"
                                        placeholder="Username"
                                        type="text"
                                        name="username"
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
                                        pattern="^(?=.*[A-Z])(?=.*\d)[A-Za-z\d]{8,16}$"
                                        required>
                                        
                                    </div>

                                    <div class="col-md-6 mb-3">

                                        <label for="phoneNumber" class="form-label fw-bold text-secondary"> Phone Number: </label>                            
                                        <input 
                                        type="text" 
                                        class="form-control" 
                                        id="phoneNumber" 
                                        name="phoneNumber" 
                                        placeholder="Phone Number" 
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

                                    <div class="col-md-12 mb-3">

                                        <label for="emailAddress" class="form-label fw-bold text-secondary"> Email Address: </label>                             
                                        <input type="email" class="form-control" id="emailAddress" name="emailAddress" placeholder="Email Address" required>
                                        
                                    </div>

                                    <div class="col-md-6 mb-3">

                                        <label for="gender" class="form-label fw-bold text-secondary"> Gender: </label>

                                        <select class="form-select bg-light" id="gender" name="gender">

                                            <option selected disabled value=""> Select Gender </option>
                                            <option value="Male"> Male </option>
                                            <option value="Female"> Female </option>
                                            <option value="Others"> Others </option>

                                        </select>

                                    </div>

                                    <div class="col-md-6 mb-3">

                                        <label for="userType" class="form-label fw-bold text-secondary"> User Type: </label>

                                        <select class="form-select bg-light" id="userType" name="userType">

                                            <option selected disabled value=""> Select User Type </option>
                                            <option value="Admin"> Admin </option>
                                            <option value="Staff"> Staff </option>
                                            <option value="Rider"> Rider </option>

                                        </select>
                                        
                                    </div>

                                </div>

                                <div class="text-end mt-4 pt-3 border-top">

                                    <button type="reset" class="btn btn-light px-4 me-2"> Clear Form </button>

                                    <button type="submit" class="btn btn-warning px-5 fw-bold shadow-sm" name="addNewUser">
                                        <i class="bi bi-check-circle me-2"></i> Add New User
                                    </button>

                                </div>
                            </div>

                        </form>
                    </div>
                </div>

            </div>
        </div>
    </section>

</main>