<?php
    require_once "../config/conn.php";

    $username = "Testrider123";
    $firstName = "Chrysler";
    $lastName = "Orocio";
    $gender = "Male";
    $email_address = "maab.enong.ui@phinmaed.com";
    $password = password_hash("Rider123!", PASSWORD_BCRYPT);
    $phoneNumber = "091234567890";
    $userType = "Rider";
    $isVerified = 1;

    $insertAccount = $conn->prepare("INSERT INTO users_table(username, first_name, last_name, gender, email_address, password, main_phone_number, user_type, is_verified) VALUES(?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $insertAccount->bind_param("ssssssssi", $username, $firstName, $lastName, $gender, $email_address, $password, $phoneNumber, $userType, $isVerified);

    $insertAccount->execute();

    echo "Account added";
?>