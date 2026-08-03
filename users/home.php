<?php
    ob_start();

    require_once "../config/conn.php";
    require_once "../config/functions.php";
    require_once "../includes/global/auth.php";
    require_once "../config/formatter.php";
    require_once "../includes/users/page-titles.php";
    require_once "../config/sweetAlert.php";

    requireRole($_SESSION["userType"]);

    $pageName = isset($_GET["page"]) ? $_GET["page"] : "main";
    $profilePictureFolderPath = "../uploads/user-images/";
    $productPictureFolderPath = "../uploads/product-images/";
    $categoryPictureFolderPath = "../uploads/category-images/";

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
        include_once "../includes/users/css-files.php";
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

        .userTable th {
            white-space: nowrap;     /* prevents wrapping if you want */
        }

        /* Equal image size */
        .product-img {
            height: 200px;
            object-fit: cover;
        }

        /* Limit description height */
        .product-desc {
            font-size: 13px;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        /* Optional: make cards cleaner */
        .dish_2i1m {
            border: 1px solid #eee;
            border-radius: 10px;
            overflow: hidden;
        }

	</style>
</head>
<body>

    <!-- Header -->
    <?php
        include_once "../includes/users/header.php";
    ?>

    <?php
        $pagePath = "pages/$pageName.php";

        if(file_exists($pagePath)) {
            include_once $pagePath;
        }

        else {
            $pageName = "main";
            include_once "pages/main.php";
        }
    ?>

    <!-- Footer -->
    <?php
        include_once "../includes/users/footer.php";
    ?>

    <!-- Script Files -->
    <?php
        include_once "../includes/users/script-files.php";
        include_once "../includes/global/sweetalert.php";      
    ?>
    
</body>
</html>

<?php
    ob_end_flush();
?>