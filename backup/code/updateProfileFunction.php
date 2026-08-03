<?php
    require_once "../../config/conn.php";

    function updateProfileInformation($username, $firstName, $middleName, $lastName, $gender) {
        global $conn;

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
                                                gender = ?
                                                WHERE username = ?");
                $updateProfile->bind_param("sssss", $firstName, $middleName, $lastName, $gender, $username);
                $updateProfile->execute();

                $conn->commit();

                return [
                    "status" => "success",
                    "message" => "Profile updated successfully!"
                ];
            }

            else {
                $conn->rollback();

                return [
                    "status" => "error",
                    "message" => "Invalid account! Please try again."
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

    function updateProfilePicture($username, $fileName) {
        global $conn;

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
                $updateProfilePicture->bind_param("ss", $fileName, $username);
                $updateProfilePicture->execute();

                $conn->commit();

                return [
                    "status" => "success",
                    "message" => "Profile picture updated successfully!"
                ];
            }

            else {
                $conn->rollback();

                return [
                    "status" => "error",
                    "message" => "Invalid account! Please try again."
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

    function updatePassword($username, $newPassword) {
        global $conn;

        try {
            $conn->begin_transaction();

            $validateAccount = $conn->prepare("SELECT * FROM users_table WHERE username = ? LIMIT 1");
            $validateAccount->bind_param("s", $username);
            $validateAccount->execute();

            $queryResult = $validateAccount->get_result();

            if($queryResult->num_rows === 1) {
                $userData = $queryResult->fetch_object();

                if(password_verify($newPassword, $userData->password)) {
                    $hashedPassword = password_hash($newPassword, PASSWORD_BCRYPT);

                    $updatePassword = $conn->prepare("UPDATE users_table
                                                    SET password = ?
                                                    WHERE username = ?");
                    $updatePassword->bind_param("ss", $hashedPassword, $username);
                    $updatePassword->execute();

                    $conn->commit();

                    return [
                        "status" => "success",
                        "message" => "Password updated successfully!"
                    ];
                }

                else {
                    $conn->rollback();

                    return [
                        "status" => "error",
                        "message" => "Invalid password! Please try again."
                    ];
                }
            }

            else {
                    $conn->rollback();

                    return [
                        "status" => "error",
                        "message" => "Invalid account! Please try again."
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

    function addAddress($username, $phoneNumber, $street, $barangay, $cityOrMunicipality, $province, $country, $landmark, $latitude, $longitude) {
        global $conn;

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

                $conn->commit();

                return [
                    "status" => "success",
                    "message" => "Address added successfully!"
                ];
            }

            else {
                $conn->rollback();

                return [
                    "status" => "error",
                    "message" => "Invalid account! Please try again."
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

    function setDefaultAddress($username, $addressId) {
        global $conn;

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

                $conn->commit();

                return [
                    "status" => "success",
                    "message" => "Address set to default successfully!"
                ];
            }

            else {
                $conn->rollback();

                return [
                    "status" => "error",
                    "message" => "Address not found! Please try again."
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

    function deleteAddres($username, $addressId) {
        global $conn;

        try {
            $validateAddress = $conn->prepare("SELECT * FROM address_table WHERE username = ? AND address_id = ? LIMIT 1");
            $validateAddress->bind_param("si", $username, $addressId);
            $validateAddress->execute();

            $queryResult = $validateAddress->get_result();

            if($queryResult->num_rows === 1) {

                $deleteAddress = $conn->prepare("DELETE FROM address_table WHERE username = ? AND address_id = ?");
                $deleteAddress->bind_param("si", $username, $addressId);
                $deleteAddress->execute();

                $conn->commit();

                return [
                    "status" => "success",
                    "message" => "Address deleted successfully!"
                ];
            }

            else {
                $conn->rollback();

                return [
                    "status" => "error",
                    "message" => "Address not found! Please try again."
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
?>