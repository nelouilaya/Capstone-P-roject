<?php
    date_default_timezone_set("Asia/Manila");
    session_start();

    $host = "localhost";
    $databaseUsername = "root";
    $databasePassword = "";
    $databaseName = "groove_monkey_bistro";

    $conn = new mysqli($host, $databaseUsername, $databasePassword, $databaseName);

    if($conn->connect_errno) {
        echo "Failed to connect to the database: " . $conn->connect_error;
        exit();
    }

    $conn->set_charset("utf8mb4");
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

?>