<?php
    require_once "../../config/conn.php";
    require_once "../../config/functions.php";

    function loginUser($username, $password) {
        global $conn;
        
        $check_account = $conn->prepare("SELECT * FROM users_table WHERE username = ? AND is_verified = 1 LIMIT 1");
        $check_account->bind_param("s", $username);

        $check_account->execute();

        $query_result = $check_account->get_result();

        if($query_result->num_rows === 1) {
            $user_data = $query_result->fetch_object();

            if(password_verify($password, $user_data->password)) {
                return [
                    "status" => "success",
                    "username" => $user_data->username,
                    "user_type" => $user_data->user_type 
                ];
            }

            else {
                return [
                    "status" => "error",
                    "message" => "Invalid username or password! Please try again."
                ];
            }
        }

        else {
            return [
                "status" => "error",
                "message" => "Invalid username or password! Please try again."
            ];
        }
    }

    function createAccount($firstName, $lastName, $username, $emailAddress, $password) {
        global $conn;

        try {
            $conn->begin_transaction();

            $checkCredentials = $conn->prepare("SELECT * FROM users_table WHERE username = ? OR email_address = ?");
            $checkCredentials->bind_param("ss", $username, $emailAddress);

            $checkCredentials->execute();

            $queryResult = $checkCredentials->get_result();

            if($queryResult->num_rows > 0) {

                $conn->rollback();

                return [
                    "status" => "error",
                    "message" => "Username or Email Address already exists! Please try again."
                ];
            }

            else {

                $hashed_password = password_hash($password, PASSWORD_BCRYPT);
                $verificationToken = generateVerificationToken();

                $createNewAccount = $conn->prepare("INSERT INTO users_table(first_name, last_name, username, email_address, password, verification_token)
                                                        VALUES(?, ?, ?, ?, ?, ?)");
                $createNewAccount->bind_param("ssssss", $firstName, $lastName, $username, $emailAddress, $hashed_password, $verificationToken);

                $createNewAccount->execute();
                $conn->commit();

                return [
                    "status" => "success",
                    "message" => "An account verification link has been sent to your email address: " . $emailAddress . ". Please check it now.",
                    "verificationToken" => $verificationToken
                ];
            }
        }

        catch(mysqli_sql_exception $e) {

            $conn->rollback();

            return [
                "status" => "error",
                "message" => "Something went wrong! Please try again."
            ];

            
        }
    }

    function verifyAccount($verificationToken) {
        global $conn;

        try {
            $conn->begin_transaction();

            $validateToken = $conn->prepare("SELECT * FROM users_table WHERE verification_token = ? LIMIT 1");
            $validateToken->bind_param("s", $verificationToken);
            $validateToken->execute();

            $queryResult = $validateToken->get_result();

            if($queryResult->num_rows === 1) {
                $verifyAccount = $conn->prepare("UPDATE users_table
                                                SET is_verified = 1, verification_token = NULL
                                                WHERE verification_token = ?
                                                ");
                $verifyAccount->bind_param("s", $verificationToken);
                $verifyAccount->execute();

                $conn->commit();

                return [
                    "status" => "success",
                    "message" => "Your account has been verified! Please login to continue."
                ];
            }

            else {
                $conn->rollback();

                return [
                    "status" => "error",
                    "message" => "Invalid token! Please try again."
                ];
            }
        }

        catch(mysqli_sql_exception $e) {
            $conn->rollback();

            return [
                    "status" => "error",
                    "message" => "Something went wrong! Please try again."
                ];
        }
    }

    function verifyCredentials($username, $emailAddress) {
        global $conn;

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

                $conn->commit();

                return [
                    "status" => "success",
                    "message" => "A reset password link has been sent to your email address: " . $emailAddress . ". Please check it now.",
                    "resetPasswordToken" => $resetPasswordToken,
                    "fullName" => $fullName
                ];
            }

            else {

                $conn->rollback();

                return [
                    "status" => "error",
                    "message" => "Invalid credentials! Please try again."
                ];
            }
        }

        catch(mysqli_sql_exception $e) {

            $conn->rollback();

            return [
                    "status" => "error",
                    "message" => "Something went wrong! Please try again."
                ];
        }
    }

    function setNewPassword($username, $password) {
        global $conn;

        try {
            $conn->begin_transaction();

            $validateAccount = $conn->prepare("SELECT * FROM users_table WHERE username = ? LIMIT 1");
            $validateAccount->bind_param("s", $username);
            $validateAccount->execute();

            $queryResult = $validateAccount->get_result();

            if($queryResult->num_rows === 1) {
                $hashedPassword = password_hash($password, PASSWORD_BCRYPT);

                $updatePassword = $conn->prepare("UPDATE users_table
                                                SET password = ?,
                                                reset_password_token = null, reset_token_expiry = null
                                                WHERE username = ?");
                $updatePassword->bind_param("ss", $hashedPassword, $username);
                $updatePassword->execute();
                $conn->commit();

                return [
                    "status" => "success",
                    "message" => "Password reset successfully! Please login to continue."
                ];
            }

            else {
                $conn->rollback();

                return [
                    "status" => "error",
                    "message" => "Account not found! Please try again"
                ];
            }
        }

        catch(mysqli_sql_exception $e) {

            $conn->rollback();

            return [
                "status" => "error",
                "message" => "Something went wrong! Please try again"
            ];
        }
    }
?>