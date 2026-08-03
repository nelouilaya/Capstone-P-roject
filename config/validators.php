<?php

    function sanitizeNames($nameInput) {

        $name = trim($nameInput);
        $name = strip_tags($name);

        $name = htmlspecialchars($name, ENT_QUOTES, "UTF-8");

        $name = preg_replace("/[^a-zA-Z-' ]/", "", $name);

        $name = preg_replace('/\s+/', ' ', $name);

        return $name;
    }

    function sanitizeCredentials($credentialInput) {
        $credential = trim($credentialInput);
        $credential = strip_tags($credential);
     
        $credential = htmlspecialchars($credential, ENT_QUOTES, 'UTF-8');

        $credential = str_replace(' ', '', $credential);

        return $credential;
    }

    function sanitizeAddress($address) {
        
        $address = trim($address);

        $address = strip_tags($address);

        $address = htmlspecialchars($address, ENT_QUOTES, 'UTF-8');

        $address = preg_replace("/[^a-zA-Z0-9\s,\.\-#\/]/", "", $address);

        return $address;
    }

    /*
        Username must have:
        1. At least 1 Uppercase letter
        2. At least 1 Lowercase letter
        3. At least 1 digit
        4. 8-6 Characters long
    */
    function validateUsername($username) {
        $pattern = "/^(?=.*[A-Z])(?=.*\d)[A-Za-z\d]{8,16}$/";

        return preg_match($pattern, $username) === 1;
    }

    /*
        Username must have:
        1. At least 1 Uppercase letter
        2. At least 1 Lowercase letter
        3. At least 1 digit
        3. At least 1 special character (!@#$%^&*)
        4. 8-6 Characters long
    */

    function validatePassword($password) {
        $pattern = "/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[!@#$%^&*])[A-Za-z\d!@#$%^&*]{8,16}$/";

        return preg_match($pattern, $password) === 1;
    }

    function validateGender($gender) {
        $allowedGenders = ["Male", "Female", "Others"];

        return in_array($gender, $allowedGenders);
    }

    function validateUserType($userType) {
        $allowedUserTypes = ["Admin", "Staff", "Rider"];

        return in_array($userType, $allowedUserTypes);
    }

    function validateFileType($fileExtension) {
        $allowedFileExtensions = ["jpg", "jpeg", "png", "gif"];

        return in_array($fileExtension, $allowedFileExtensions);
    }

    function validatePhoneNumber($phoneNumber) {
        $pattern = "/^(\+63\d{10}|09\d{9})$/";

        return preg_match($pattern, $phoneNumber);
    }

    function validatePrice($productPrice) {
        return is_numeric($productPrice) && (float)$productPrice >= 1.0;
    }

    function validateAmount($amount) {
        return ctype_digit($amount) && (int)$amount >= 1;
    }

    function validateOrderStatus($orderStatus) {
        $allowedOrders = ["Pending", "Confirmed", "Preparing Order", "Out for Delivery", "Delivered"];

        return in_array($orderStatus, $allowedOrders);
    }

    function validateTransportationType($transportationType) {
        $allowedTransportationTypes = ["Bicycle", "Tricycle", "Motorcycle", "Car", "E-Bike"];

        return in_array($transportationType, $allowedTransportationTypes);
    }
?>