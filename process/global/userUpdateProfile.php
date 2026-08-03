<?php

    require_once "../../config/conn.php";
    require_once "../../config/sweetAlert.php";
    require_once "../../config/validators.php";
    require_once "../../config/functions.php";
    require_once "../../includes/global/logger.php";

    if($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["submitUpdateProfile"])) {

        $username = sanitizeCredentials($_SESSION["username"]);
        $loggedInUserType = strtolower($_SESSION["userType"]);

        $userType = $loggedInUserType === "customer" ? "users" : $loggedInUserType;
        $userType = $userType === "staff" ? "admin" : $userType;

        $additionalParam = $userType !== "users" ? "&update-profile=true" : "";

        $firstName = sanitizeNames($_POST["firstName"]);
        $middleName = sanitizeNames($_POST["middleName"]);
        $lastName = sanitizeNames($_POST["lastName"]);
        $gender = sanitizeCredentials($_POST["gender"]);
        $mainPhoneNumber = trim($_POST["mainPhoneNumber"]);

        if(empty($username) || empty($firstName) || empty($lastName) || empty($gender)) {
            notification("error", "Invalid Input", "Invalid inputs! Please try again.");
            header("Location: ../../$userType/home.php?page=profile$additionalParam");
            exit();
        }

        else if(!validateGender($gender)) {
            notification("error", "Invalid Gender", "Invalid gender! Please try again.");
            header("Location: ../../$userType/home.php?page=profile$additionalParam");
            exit();
        }

        else if(!validatePhoneNumber($mainPhoneNumber)) {
            notification("error", "Invalid Phone Number", "Invalid phone number format! Please try again.");
            header("Location: ../../$userType/home.php?page=profile$additionalParam");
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
                    $updateProfile = $conn->prepare("UPDATE users_table
                                                    SET first_name = ?,
                                                    middle_name = ?,
                                                    last_name = ?,
                                                    gender = ?,
                                                    main_phone_number = ?
                                                    WHERE username = ?");
                    $updateProfile->bind_param("ssssss", $firstName, $middleName, $lastName, $gender, $mainPhoneNumber, $username);
                    $updateProfile->execute();

                    addUserLog($username, "Profile Update", "Updated profile information");

                    $conn->commit();

                    notification("success", "Profile Updated", "Profile updated successfully!");
                    header("Location: ../../$userType/home.php?page=profile$additionalParam");
                    exit();
                    
                }

                else {
                    $conn->rollback();

                    notification("error", "Invalid Account", "Invalid account! Please try again.");
                    header("Location: ../../$userType/home.php?page=profile$additionalParam");
                    exit();
                    
                }
            }

            catch(mysqli_sql_exception $e) {

                $conn->rollback();

                notification("error", "Invalid Update", "Something went wrong! Please try again.");
                header("Location: ../../$userType/home.php?page=profile$additionalParam");
                exit();   
            }
        }
    }

    else if($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["submitProfilePicture"])) {
        
        $username = sanitizeCredentials($_SESSION["username"]); 
        $loggedInUserType = strtolower($_SESSION["userType"]);

        $userType = $loggedInUserType === "customer" ? "users" : $loggedInUserType;
        $userType = $userType === "staff" ? "admin" : $userType;

        $additionalParam = $userType !== "users" ? "&update-photo=true" : "";
        
        $fileName = $_FILES["profilePicture"]["name"];
        $fileTmp = $_FILES["profilePicture"]["tmp_name"];
        $fileSize = $_FILES["profilePicture"]["size"];
        $isFileError = $_FILES["profilePicture"]["error"];
 
        $fileExtention = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

        if(!validateFileType($fileExtention) || $isFileError !== 0) {
            notification("error", "Invalid Upload", "Invalid or corrupted file! Please try again.");
            header("Location: ../../$userType/home.php?page=profile$additionalParam");
            exit();
        }

        // Greater than 20MB
        else if($fileSize > 20000000) {
            notification("error", "Invalid Upload", "File is too large! Please try again.");
            header("Location: ../../$userType/home.php?page=profile$additionalParam");
            exit();
        }

        else {
            $uniqueFileName = "img_" . $username . "_" . uniqid() . "." . $fileExtention;

            try {
                $conn->begin_transaction();
                
                $validateAccount = $conn->prepare("SELECT * FROM users_table WHERE username = ? LIMIT 1");
                $validateAccount->bind_param("s", $username);
                $validateAccount->execute();

                $queryResult = $validateAccount->get_result();

                if($queryResult->num_rows === 1) {
                    $updateProfilePicture = $conn->prepare("UPDATE users_table
                                                    SET profile_picture = ?
                                                    WHERE username = ?");
                    $updateProfilePicture->bind_param("ss", $uniqueFileName, $username);
                    $updateProfilePicture->execute();

                    $uploadPath = "../../uploads/user-images/" . $uniqueFileName;
                    move_uploaded_file($fileTmp, $uploadPath);

                    addUserLog($username, "Profile Update", "Changed profile picture");

                    $conn->commit();

                    notification("success", "Profile Updated", "Profile picture updated successfully!");
                    header("Location: ../../$userType/home.php?page=profile$additionalParam");
                    exit();
                }

                else {
                    $conn->rollback();

                    notification("error", "Invalid Account", "Invalid account! Please try again.");
                    header("Location: ../../$userType/home.php?page=profile$additionalParam");
                    exit();
                }
            }

            catch(mysqli_sql_exception $e) {

                $conn->rollback();

                notification("error", "Invalid Upload", "Something went wrong! Please try again.");
                header("Location: ../../$userType/home.php?page=profile$additionalParam");
                exit();
            }
        }
    }

    else if($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["submitPasswordUpdate"])) {
        
        $username = $_SESSION["username"];

        $loggedInUserType = strtolower($_SESSION["userType"]);
        $userType = $loggedInUserType === "customer" ? "users" : $loggedInUserType;
        $userType = $userType === "staff" ? "admin" : $userType;
        
        $additionalParam = $userType !== "users" ? "&update-password=true" : "&passwordsTab=true";
        
        $currentPassword = sanitizeCredentials($_POST["currentPassword"]);
        $newPassword = sanitizeCredentials($_POST["newPassword"]);
        $confirmNewPassword = sanitizeCredentials($_POST["confirmNewPassword"]);

        if(empty($username) || empty($currentPassword) || empty($newPassword) || empty($confirmNewPassword)) {
            notification("error", "Invalid Input", "Invalid input! Please try again.");
            header("Location: ../../$userType/home.php?page=profile$additionalParam");
            exit();
        }

        else if(!validatePassword($newPassword)) {
            notification("error", "Invalid Password", "Invalid password format! Please try again.");
            header("Location: ../../$userType/home.php?page=profile$additionalParam");
            exit();
        }

        else if($newPassword !== $confirmNewPassword) {
            notification("error", "Password Mismatch", "Passwords don't match! Please try again.");
            header("Location: ../../$userType/home.php?page=profile$additionalParam");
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
                    $userData = $queryResult->fetch_object();

                    if(password_verify($currentPassword, $userData->password)) {
                        $hashedPassword = password_hash($newPassword, PASSWORD_BCRYPT);

                        $updatePassword = $conn->prepare("UPDATE users_table
                                                        SET password = ?
                                                        WHERE username = ?");
                        $updatePassword->bind_param("ss", $hashedPassword, $username);
                        $updatePassword->execute();

                        addUserLog($username, "Profile update", "Changed password");

                        $conn->commit();

                        notification("success", "Password Updated", "Password updated successfully!");
                        header("Location: ../../$userType/home.php?page=profile$additionalParam");
                        exit();

                    }

                    else {
                        $conn->rollback();

                        notification("error", "Invalid Password", "Invalid password! Please try again.");
                        header("Location: ../../$userType/home.php?page=profile$additionalParam");
                        exit();
                        
                    }
                }

                else {
                    $conn->rollback();

                    notification("error", "Invalid Account", "Invalid account! Please try again.");
                    header("Location: ../../$userType/home.php?page=profile$additionalParam");
                    exit();

                }
            }

            catch(mysqli_sql_exception $e) {

                $conn->rollback();

                notification("error", "Update Failed", "Something went wrong! Please try again.");
                header("Location: ../../users/home.php?page=profile&passwordsTab=true");
                exit();
            }
        }
    }

    else if($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["submitAddressDetails"])) {

        $username = $_SESSION["username"];
        $phoneNumber = trim($_POST["phoneNumber"]);
        $street = sanitizeAddress($_POST["street"]);
        $barangay = sanitizeAddress($_POST["barangay"]);
        $cityOrMunicipality = sanitizeAddress($_POST["cityOrMunicipality"]);
        $province = sanitizeAddress($_POST["province"]);
        $country = sanitizeAddress($_POST["country"]);
        $landmark = sanitizeAddress($_POST["landmark"]);
        $latitude = trim($_POST["latitude"]);
        $longitude = trim($_POST["longitude"]);

        if(empty($username) || empty($phoneNumber) || empty($street) | empty($barangay)) {
            notification("error", "Invalid Input", "Invalid input! Please try again.");
            header("Location: ../../users/home.php?page=profile&addressTab=true");
            exit();
        }

        else if(!validatePhoneNumber($phoneNumber)) {
            notification("error", "Invalid Phone Number", "Invalid number format! Please try again.");
            header("Location: ../../users/home.php?page=profile&addressTab=true");
            exit();
        }

        else {

            try {
                $validateAccount = $conn->prepare("SELECT * FROM users_table WHERE username = ? LIMIT 1");
                $validateAccount->bind_param("s", $username);
                $validateAccount->execute();

                $queryResult = $validateAccount->get_result();

                if($queryResult->num_rows === 1) {

                    $addNewAddress = $conn->prepare("INSERT INTO address_table(username, street, barangay, city_municipality, province, country, landmark, latitude, longitude, phone_number)
                                                    VALUES(?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
                    $addNewAddress->bind_param("sssssssdds", $username, $street, $barangay, $cityOrMunicipality, $province, $country, $landmark, $latitude, $longitude, $phoneNumber);
                    $addNewAddress->execute();

                    addUserLog($username, "Address Update", "Added a new address");

                    $conn->commit();

                    notification("success", "Address Added", "Address added successfully!");
                    header("Location: ../../users/home.php?page=profile&addressTab=true");
                    exit();
                }

                else {
                    $conn->rollback();

                    notification("error", "Invalid Account", "Invalid account! Please try again.");
                    header("Location: ../../users/home.php?page=profile&addressTab=true");
                    exit();
                }
            }

            catch(mysqli_sql_exception $e) {
                $conn->rollback();

                notification("error", "Add Failed", "Something went wrong! Please try again.");
                header("Location: ../../users/home.php?page=profile&addressTab=true");
                exit();
            }
        }
    }

    else if($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["submitDefaultAddress"])) {
        $username = $_SESSION["username"];
        $addressId = trim(base64_decode($_POST["addressId"]));

        if(empty($username) || empty($addressId)) {
            notification("error", "Invalid Input", "Invalid input! Please try again.");
            header("Location: ../../users/home.php?page=profile&addressTab=true");
            exit();
        }

        else {

            try {
                $validateAddress = $conn->prepare("SELECT * FROM address_table WHERE username = ? AND address_id = ? LIMIT 1");
                $validateAddress->bind_param("si", $username, $addressId);
                $validateAddress->execute();

                $queryResult = $validateAddress->get_result();

                if($queryResult->num_rows === 1) {

                    $unsetDefaultAddress = $conn->prepare("UPDATE address_table SET is_default = 0 WHERE username = ?");
                    $unsetDefaultAddress->bind_param("s", $username);
                    $unsetDefaultAddress->execute();

                    $setDefaultAddress = $conn->prepare("UPDATE address_table SET is_default = 1 WHERE username = ? AND address_id = ?");
                    $setDefaultAddress->bind_param("si", $username, $addressId);
                    $setDefaultAddress->execute();  

                    addUserLog($username, "Address Update", "Set a default address");

                    $conn->commit();

                    notification("success", "Default Address Updated", "Default address set successfully!");
                    header("Location: ../../users/home.php?page=profile&addressTab=true");
                    exit();
                }

                else {
                    $conn->rollback();

                    notification("error", "Invalid Address", "Address not found! Please try again.");
                    header("Location: ../../users/home.php?page=profile&addressTab=true");
                    exit();
                    
                }
            }

            catch(mysqli_sql_exception $e) {
                $conn->rollback();

                notification("error", "Set Failed", "Something went wrong! Please try again.");
                header("Location: ../../users/home.php?page=profile&addressTab=true");
                exit();

            }
        }
    }

    else if($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["submitDeleteAddress"])) {
        $username = $_SESSION["username"];
        $addressId = trim(base64_decode($_POST["addressId"]));

        if(empty($username) || empty($addressId)) {
            notification("error", "Invalid Input", "Invalid input! Please try again.");
            header("Location: ../../users/home.php?page=profile&addressTab=true");
            exit();
        }

        else {

            try {
                $validateAddress = $conn->prepare("SELECT * FROM address_table WHERE username = ? AND address_id = ? LIMIT 1");
                $validateAddress->bind_param("si", $username, $addressId);
                $validateAddress->execute();

                $queryResult = $validateAddress->get_result();

                if($queryResult->num_rows === 1) {

                    $deleteAddress = $conn->prepare("DELETE FROM address_table WHERE username = ? AND address_id = ?");
                    $deleteAddress->bind_param("si", $username, $addressId);
                    $deleteAddress->execute();

                    addUserLog($username, "Address Update", "Deleted an address");

                    $conn->commit();

                    notification("success", "Address Deleted", "Address deleted successfully!");
                    header("Location: ../../users/home.php?page=profile&addressTab=true");
                    exit();
                    
                }

                else {
                    $conn->rollback();

                    notification("error", "Invalid Address", "Address not found! Please try again.");
                    header("Location: ../../users/home.php?page=profile&addressTab=true");
                    exit();
                }
            }

            catch(mysqli_sql_exception $e) {
                $conn->rollback();

                notification("error", "Set Failed", "Something went wrong! Please try again.");
                header("Location: ../../users/home.php?page=profile&addressTab=true");
                exit();
            }
        }
    }

    else {
        header("Location: ../../index.php");
        exit();
    }
?>