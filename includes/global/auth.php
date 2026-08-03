<?php
    function requireRole($user_type) {
        if(!isset($_SESSION["isLoggedIn"]) || $_SESSION["userType"] !== $user_type) {
            header("Location: ../index.php");
            exit();
        }
    }

    function checkAccess($user_type) {
        if($user_type !== "Admin") {
            notification("error", "Access Denied", "You are not allowed to access this page!");
            header("Location: home.php?page=dashboard");
            exit();
        }
    }
?>