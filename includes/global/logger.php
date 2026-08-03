<?php
    function addUserLog($username, $action, $description) {
        global $conn;

        try {

            $conn->begin_transaction();

            $addNewLog = $conn->prepare("INSERT INTO users_logs_table(username, action, action_description)
                                        VALUES(?, ?, ?)");
            $addNewLog->bind_param("sss", $username, $action, $description);
            $addNewLog->execute();

            $conn->commit();

            return [
                "status" => "success",
                "message" => "Log added successfully!"
            ];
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