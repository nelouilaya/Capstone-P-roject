<?php
    require_once "../../config/conn.php";
    require_once "../../config/sweetAlert.php";
    require_once "../../config/validators.php";
    require_once "../../config/functions.php";
    require_once "../../config/mailer.php";
    require_once "../../includes/global/logger.php";

    if($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["submitLoginCredentials"])) {
        
        $username = sanitizeCredentials($_POST["username"]);
        $password = sanitizeCredentials($_POST["password"]);

        if(empty($username) || empty($password)) {
            notification("error", "Invalid Input!", "Invalid input! Please try again.");
            header("Location: ../../index.php");
            exit();
        }

        else {

            try {

                $validateAccount = $conn->prepare("SELECT * FROM users_table WHERE username = ? AND is_verified = 1 LIMIT 1");
                $validateAccount->bind_param("s", $username);

                $validateAccount->execute();

                $queryResult = $validateAccount->get_result();

                if($queryResult->num_rows === 1) {
                    $userData = $queryResult->fetch_object();

                    if(password_verify($password, $userData->password)) {
                        $userType = $userData->user_type;

                        // Regenerate session for security
                        session_regenerate_id(true);

                        $_SESSION["isLoggedIn"] = true;
                        $_SESSION["userType"] = $userType;
                        $_SESSION["username"] = $username;

                        addUserLog($username, "Log In", "Logged in");
                        notification("success", "Account Logged In", "Welcome to Monkey Groove Bistro!");

                        switch($userType) {
                            case "Admin":
                                header("Location: ../../admin/home.php");
                                break;
                                
                            case "Staff":
                                header("Location: ../../admin/home.php");
                                break;

                            case "Rider":
                                header("Location: ../../rider/home.php");
                                break;

                            case "Customer":
                                header("Location: ../../users/home.php");
                                break;

                            default:
                                notification("error", "Invalid Account!", "Invalid account! Please try again.");
                                header("Location: ../../index.php");
                                exit();
                        }
                    }

                    else {
                        notification("error", "Invalid Account!", "Invalid username or password! Please try again.");
                        header("Location: ../../index.php");
                        exit();
                    }
                }

                else {
                    notification("error", "Invalid Account!", "Invalid username or password! Please try again.");
                    header("Location: ../../index.php");
                    exit();
                }
            }

            catch(mysqli_sql_exception $e) {
                notification("error", "Invalid Account!", "Something went wrong! Please try again.");
                header("Location: ../../index.php");
                exit();
            }   
        }
    }

    // Register Account
    else if($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["submitRegistrationCredentials"])) {
        
        $firstName = sanitizeNames($_POST["firstName"]);
        $lastName = sanitizeNames($_POST["lastName"]);
        $username = sanitizeCredentials($_POST["username"]);
        $emailAddress = filter_var($_POST["emailAddress"], FILTER_SANITIZE_EMAIL);
        $password = sanitizeCredentials($_POST["password"]);
        $confirmPassword = sanitizeCredentials($_POST["confirmPassword"]);

        if(filter_var($emailAddress, FILTER_VALIDATE_EMAIL)) {
            if(!validateUsername($username)) {
                notification("error", "Invalid Username Format", "Invalid username format! Please try again.");
                header("Location: ../../index.php");
                exit();
            }

            else if(!validatePassword($password)) {
                notification("error", "Invalid Password Format", "Invalid password format! Please try again.");
                header("Location: ../../index.php");
                exit();
            }

            else if($password !== $confirmPassword) {
                notification("error", "Password Mistmatch", "Your password don't match! Please try again.");
                header("Location: ../../index.php");
                exit();
            }

            else {

                try {
                    $conn->begin_transaction();

                    $checkCredentials = $conn->prepare("SELECT * FROM users_table WHERE username = ? OR email_address = ?");
                    $checkCredentials->bind_param("ss", $username, $emailAddress);

                    $checkCredentials->execute();

                    $queryResult = $checkCredentials->get_result();

                    if($queryResult->num_rows > 0) {

                        $conn->rollback();

                        notification("error", "Account Exist", "Username or email address already exists! Please try again.");
                        header("Location: ../../index.php");
                        exit();
                    }

                    else {

                        $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
                        $verificationToken = generateVerificationToken();

                        $createNewAccount = $conn->prepare("INSERT INTO users_table(first_name, last_name, username, email_address, password, verification_token)
                                                                VALUES(?, ?, ?, ?, ?, ?)");
                        $createNewAccount->bind_param("ssssss", $firstName, $lastName, $username, $emailAddress, $hashedPassword, $verificationToken);

                        $createNewAccount->execute();
                        $conn->commit();

                        $fullName = $firstName . " " . $lastName;  

                        $verificationLink = "http://localhost/groove_monkey_bistro/process/global/verify-account.php?verification-token=$verificationToken";
                        
                        verify_account($emailAddress, $fullName, $verificationLink);

                        notification("success", "Account Created", "An account verification link has been sent to your email address: " . $emailAddress . ". Please check it now.");
                        header("Location: ../../index.php");
                        exit();
                        
                    }
                }

                catch(mysqli_sql_exception $e) {

                    $conn->rollback();

                    notification("error", "Registration Failed", "Something went wrong! Please try again.");
                    header("Location: ../../index.php");
                    exit();
                }

            }
        }
    }    
    
    // Forgot Password
    else if($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["submitResetCredentials"])) {
        $username = sanitizeCredentials($_POST["username"]);
        $emailAddress = filter_var($_POST["emailAddress"], FILTER_SANITIZE_EMAIL);

        if(empty($username) || empty($emailAddress)) {
            notification("error", "Invalid Credentials", "Invalid credentials! Please try again.");
            header("Location: ../../index.php");
            exit();
        }

        else if(!filter_var($emailAddress, FILTER_VALIDATE_EMAIL)) {
            notification("error", "Invalid Email Format", "Invalid email address format! Please try again.");
            header("Location: ../../index.php");
            exit();
        }

        else {

            try {
                $conn->begin_transaction();

                $verifyCredentials = $conn->prepare("SELECT * FROM users_table WHERE username = ? AND email_address = ? AND is_verified = 1 LIMIT 1");
                $verifyCredentials->bind_param("ss", $username, $emailAddress);
                $verifyCredentials->execute();

                $queryResult = $verifyCredentials->get_result();

                if($queryResult->num_rows === 1) {
                    $userData = $queryResult->fetch_object();

                    $resetPasswordToken = generateVerificationToken();
                    $passwordTokenExpiry = generateExpiryTime(5);

                    $fullName = $userData->first_name . " " . $userData->last_name;

                    $updatePasswordToken = $conn->prepare("UPDATE users_table
                                                        SET reset_password_token = ?,
                                                        reset_token_expiry = ?
                                                        WHERE username = ? AND email_address = ?
                                                        ");
                    $updatePasswordToken->bind_param("ssss", $resetPasswordToken, $passwordTokenExpiry, $username, $emailAddress);
                    $updatePasswordToken->execute();

                    $resetPasswordLink = "http://localhost/groove_monkey_bistro/reset-password.php?reset-password-token=$resetPasswordToken";
                    
                    send_reset_password_link($emailAddress, $fullName, $resetPasswordLink);
                    
                    $conn->commit();

                    notification("success", "Password Reset Requested", "A reset password link has been sent to your email address: " . $emailAddress . ". Please check it now.");
                    header("Location: ../../index.php");
                    exit();
                }

                else {

                    $conn->rollback();

                    notification("success", "Invalid Account", "Invalid account! Please try again.");
                    header("Location: ../../index.php");
                    exit();
                }
            }

            catch(mysqli_sql_exception $e) {

                $conn->rollback();

                notification("success", "Submit Failed", "Something went wrong! Please try again.");
                header("Location: ../../index.php");
                exit();
            }
        }
    }

    // Reset Password
    else if($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["submitPasswordCredentials"])) {
        
        $username = sanitizeCredentials($_POST["username"]);
        $newPassword = sanitizeCredentials($_POST["newPassword"]);
        $confirmNewPassword = sanitizeCredentials($_POST["confirmNewPassword"]);

        if(empty($newPassword) || empty($confirmNewPassword)) {
            notification("icon", "Invalid Passwords", "Invalid passwords! Please try again.");
            header("Location: ../../reset-password.php");
            exit();
        }

        else if(!validatePassword($newPassword)) {
            notification("error", "Invalid Password Format", "Invalid password format! Please try again.");
            header("Location: ../../reset-password.php");
            exit();
        }

        else if($newPassword !== $confirmNewPassword) {
            notification("error", "Password Mistmatch", "Passwords don't match! Please try again.");
            header("Location: ../../reset-password.php");
            exit();
        }

        else {

            try {
                $conn->begin_transaction();

                $validateAccount = $conn->prepare("SELECT * FROM users_table WHERE username = ? LIMIT 1");
                $validateAccount->bind_param("s", $username);
                $validateAccount->execute();

                $queryResult = $validateAccount->get_result();

                if($queryResult->num_rows === 1) {
                    $hashedPassword = password_hash($newPassword, PASSWORD_BCRYPT);

                    $updatePassword = $conn->prepare("UPDATE users_table
                                                    SET password = ?,
                                                    reset_password_token = null, reset_token_expiry = null
                                                    WHERE username = ?");
                    $updatePassword->bind_param("ss", $hashedPassword, $username);
                    $updatePassword->execute();

                    addUserLog($username, "Profile Update", "Changed password");
                    $conn->commit();

                    notification("success", "Password Reset Successfully", "Password reset successfully! Please login to continue.");
                    header("Location: ../../index.php");
                    exit();
                }

                else {
                    $conn->rollback();

                    notification("error", "Invalid Account", "Account not found! Please try again.");
                    header("Location: ../../reset-password.php");
                    exit();
                }
            }

            catch(mysqli_sql_exception $e) {

                $conn->rollback();

                notification("error", "Invalid Reset", "Something went wrong! Please try again.");
                header("Location: ../../reset-password.php");
                exit();
            }
        }
    }

    else {
        header("Location: ../../index.php");
        exit();
    }
?>