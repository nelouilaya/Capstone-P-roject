<?php
    function sendUserMessage($recipient, $title, $message, $sender) {
        global $conn;

        try {

            $conn->begin_transaction();

            $sendMessage = $conn->prepare("INSERT INTO inbox_table(recipient, title, message, sent_by)
                                        VALUES(?, ?, ?, ?)");
            $sendMessage->bind_param("ssss", $recipient, $title, $message, $sender);
            $sendMessage->execute();

            $conn->commit();

            return [
                "status" => "success",
                "message" => "Message sent successfully!"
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