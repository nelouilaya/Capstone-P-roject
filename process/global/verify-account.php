<?php
    require_once "../../config/conn.php";
    require_once "../../config/sweetAlert.php";
    require_once "../../config/functions.php";
    require_once "../../config/validators.php";
    

    if($_SERVER["REQUEST_METHOD"] === "GET" && isset($_GET["verification-token"])) {   
        $verificationToken = sanitizeCredentials($_GET["verification-token"]);

        if(empty($verificationToken)) {
            header("Location: ../../index.php");
            exit();
        }

        else {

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

                    notification("success", "Account Verified", "Your account has been verified! Please login to continue.");
                    header("Location: ../../index.php");
                    exit();
                    
                }

                else {
                    $conn->rollback();

                    notification("error", "Invalid Token", "Invalid token! Please try again.");
                    header("Location: ../../index.php");
                    exit();
                }
            }

            catch(mysqli_sql_exception $e) {
                $conn->rollback();

                notification("error", "Invalid Verification", "Something went wrong! Please try again.");
                header("Location: ../../index.php");
                exit();
            }
   
        }
    }

    header("Location: ../../index.php");
    exit();
   
?>