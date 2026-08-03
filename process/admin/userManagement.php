<?php
    require_once "../../config/conn.php";
    require_once "../../config/sweetAlert.php";
    require_once "../../config/validators.php";
    require_once "../../config/mailer.php";
    require_once "../../config/functions.php";
    require_once "../../includes/global/logger.php";


    if($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["addNewUser"])) {

        $loggedInUser = $_SESSION["username"];
        
        $firstName = sanitizeNames($_POST["firstName"]);
        $lastName = sanitizeNames($_POST["lastName"]);
        $username = sanitizeCredentials($_POST["username"]);
        $phoneNumber = htmlspecialchars($_POST["phoneNumber"]);
        $emailAddress = filter_var($_POST["emailAddress"], FILTER_SANITIZE_EMAIL);
        $gender = sanitizeNames($_POST["gender"]);
        $userType = sanitizeNames($_POST["userType"]);
        $generatedPassword = strtoupper($lastName) . "@" . substr($phoneNumber, -4); 
        
        if(empty($loggedInUser) || empty($firstName) || emptY($lastName) || empty($username) || empty($phoneNumber) || empty($emailAddress) || empty($gender) || empty($userType)) {
            notification("error", "Invalid Input", "Invalid input! Please try again.");
            header("Location: ../../admin/home.php?page=add-user");
            exit();
        }

        else if(!validateUsername($username)) {
            notification("error", "Invalid Format", "Invalid username format! Please try again.");
            header("Location: ../../admin/home.php?page=add-user");
            exit();
        }

        else if(!validatePhoneNumber($phoneNumber)) {
            notification("error", "Invalid Format", "Invalid phone number format! Please try again.");
            header("Location: ../../admin/home.php?page=add-user");
            exit();
        }

        else if(!filter_var($emailAddress, FILTER_VALIDATE_EMAIL)) {
            notification("error", "Invalid Format", "Invalid email address format! Please try again.");
            header("Location: ../../admin/home.php?page=add-user");
            exit();
        }

        else if(!validateGender($gender)) {
            notification("error", "Invalid Gender", "Invalid gender! Please try again.");
            header("Location: ../../admin/home.php?page=add-user");
            exit();
        }

        else if(!validateUserType($userType)) {
            notification("error", "Invalid Type", "Invalid user type! Please try again.");
            header("Location: ../../admin/home.php?page=add-user");
            exit();
        }

        else {
            try {
                $conn->begin_transaction();

                $validateAccount = $conn->prepare("SELECT * FROM users_table WHERE username = ? OR email_address = ?");
                $validateAccount->bind_param("ss", $username, $emailAddress);
                $validateAccount->execute();

                $queryResult = $validateAccount->get_result();

                if($queryResult->num_rows === 0) {
                    $hashedPassword = password_hash($generatedPassword, PASSWORD_BCRYPT);
                    $verified = 1;

                    $addNewUser = $conn->prepare("INSERT INTO users_table(username, first_name, last_name, gender, email_address, password, user_type, main_phone_number, is_verified)
                                                VALUES(?, ?, ?, ?, ?, ?, ?, ?, ?)");
                    $addNewUser->bind_param("ssssssssi", $username, $firstName, $lastName, $gender, $emailAddress, $hashedPassword, $userType, $phoneNumber, $verified);
                    $addNewUser->execute();

                    addUserLog($loggedInUser, "Add User", "Added a new " . $userType . ": " . $firstName . " " . $lastName);
                    notifyNewUser($emailAddress, $firstName . " " . $lastName, $username, $generatedPassword, $userType);
                
                    $conn->commit();

                    notification("success", "User Added", "User added successfully!");
                    header("Location: ../../admin/home.php?page=user-accounts");
                    exit();
                }

                else {
                    $conn->rollback();
                    notification("error", "User Exists", "This user already exists! Please try again.");
                    header("Location: ../../admin/home.php?page=add-user");
                    exit();
                }
            }

            catch(mysqli_sql_exception $e) {
                $conn->rollback();

                notification("error", "Error Occurred", "Something went wrong! Please try again." . $e->getMessage());
                header("Location: ../../admin/home.php?page=add-user");
                exit();
            }
        }
    }

    else if($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["deleteUser"])) {
        
        $loggedInUser = $_SESSION["username"];
        $name = sanitizeNames($_POST["user"]);
        $username = sanitizeCredentials(base64_decode($_POST["deleteUsername"]));

        if(empty($loggedInUser) || empty($name) || empty($username)) {
            notification("error", "Invalid Input", "Invalid input! Please try again.");
            header("Location: ../../admin/home.php?page=user-accounts");
            exit();
        }

        else {
            try {
                $conn->begin_transaction();

                $validateUser = $conn->prepare("SELECT * FROM users_table WHERE username = ? AND is_verified = 1 LIMIT 1");
                $validateUser->bind_param("s", $username);
                $validateUser->execute();

                $queryResult = $validateUser->get_result();

                if($queryResult->num_rows === 1) {
                    $deleteUser = $conn->prepare("DELETE FROM users_table WHERE username = ?");
                    $deleteUser->bind_param("s", $username);
                    $deleteUser->execute();

                    addUserLog($loggedInUser, "Delete User", "Deleted a user: " . $name);

                    $conn->commit();

                    notification("success", "User Deleted", "User deleted successfully!");
                    header("Location: ../../admin/home.php?page=user-accounts");
                    exit();
                }

                else {
                    $conn->rollback();

                    notification("error", "Invalid User", "Invalid user! Please try again.");
                    header("Location: ../../admin/home.php?page=user-accounts");
                    exit();
                }
            }

            catch(mysqli_sql_exception $e) {
                $conn->rollback();
                notification("error", "Error Occurred", "Something went wrong! Please try again.");
                header("Location: ../../admin/home.php?page=user-accounts");
                exit();
            }
        }
    }

    else {
        header("Location: ../../index.php");
        exit();
    }
?>