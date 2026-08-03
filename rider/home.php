<?php
    ob_start();

    require_once "../config/conn.php";
    require_once "../config/functions.php";
    require_once "../includes/global/auth.php";
    require_once "../config/formatter.php";
    require_once "../includes/admin/page-titles.php";
    require_once "../config/sweetAlert.php";

    requireRole($_SESSION["userType"]);

    $pageName = isset($_GET["page"]) ? $_GET["page"] : "dashboard";
    $profilePictureFolderPath = "../uploads/user-images/";

    $productPictureFolderPath = "../uploads/product-images/";
    $categoryPictureFolderPath = "../uploads/category-images/";
    $ingredientsPictureFolderPath = "../uploads/ingredient-images/";

    $loggedInUser = $_SESSION["username"];

    try {
        $getUserData = $conn->prepare("SELECT * FROM users_table WHERE username = ? LIMIT 1");
        $getUserData->bind_param("s", $loggedInUser);
        $getUserData->execute();

        $queryResult = $getUserData->get_result();

        if($queryResult->num_rows === 1) {
            $userData = $queryResult->fetch_object();

            $firstName = $userData->first_name;
            $middleName = $userData->middle_name ?? "";
            $lastName = $userData->last_name;
            $gender = $userData->gender;
            $username = $userData->username;
            $emailAddress = $userData->email_address;
            $userType = $userData->user_type;
            $mainPhoneNumber = $userData->main_phone_number;
            $profilePicture = $userData->profile_picture;
            $updatedAt = formatTimestamp($userData->updated_at);

            if(empty($profilePicture) || $profilePicture === null || !file_exists($profilePictureFolderPath . $profilePicture)) {
                $profilePicture = "default-profile-image.png";
            }

            $getOrdersToday = $conn->prepare("SELECT COUNT(*) AS 'delivered_orders' FROM orders_table WHERE order_status = 'Delivered' AND DATE(delivered_at) = CURDATE() AND delivered_by = ?");
            $getOrdersToday->bind_param("s", $loggedInUser);
            $getOrdersToday->execute();

            $ordersTodayResult = $getOrdersToday->get_result();
            $deliveredOrders = $ordersTodayResult->fetch_array()["delivered_orders"];

            $getActiveOrders = $conn->prepare("SELECT COUNT(*) AS active_orders FROM orders_table WHERE order_status = 'Out for Delivery' AND delivered_by = ?");
            $getActiveOrders->bind_param("s", $loggedInUser);
            $getActiveOrders->execute();

            $activeOrdersResult = $getActiveOrders->get_result();
            $activeOrders = $activeOrdersResult->fetch_array()["active_orders"];
        }

        else {
            notification("error", "Invalid Account", "Invalid account! Please login to continue.");
            header("Location: ../index.php");
            exit();
        }
    }

    catch(mysqli_sql_exception $e) {
        notification("error", "Invalid Account", "Something went wrong! Please try again.");
        header("Location: ../index.php");
        exit();
    }
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <?php
        include_once "../includes/global/pagetitle.php";
    ?>

    <!-- CSS/CDN Files -->
    <?php
        include_once "../includes/rider/css-files.php";
        include_once "../includes/global/leaflet.php";
    ?>

    <style>
        #map {
            height: 400px;
            width: 100%;
            margin-bottom: 16px;
        }

        input {
            width: 100%;
            margin-bottom: 8px;
        }

        .userTable td,
        .userTable th {
            vertical-align: middle;  /* vertical centering */
            width: 200px;
        }

        .userTable td {
            font-size: 14px;
        }
    </style>
</head>

<body>

    <!-- Header -->
    <?php
        include_once "../includes/rider/header.php";
    ?>

    <?php
        include_once "../includes/rider/sidebar.php";
    ?>

    <?php
        $pagePath = "pages/$pageName.php";

        if (file_exists($pagePath)) {
            include_once $pagePath;
        } 
        
        else {
            $pageName = "dashboard";
            include_once "pages/dashboard.php";
        }
    ?>

    <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

    <!-- Footer -->
    <?php
        include_once "../includes/rider/footer.php";
    ?>

    <!-- Script Files -->
    <?php
        include_once "../includes/rider/script-files.php";
        include_once "../includes/global/sweetalert.php";
    ?>

</body>

</html>

<?php
ob_end_flush();
?>