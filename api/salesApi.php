<?php

    require_once "../config/conn.php";

    if($_SERVER["REQUEST_METHOD"] === "GET" && isset($_GET["getMonthlySales"])) {

        $month = isset($_GET["month"]) ? (int)$_GET["month"] : date("m");
        $year = isset($_GET["year"]) ? (int)$_GET["year"] : date("Y");

        try {
            $getMonthlySales = $conn->prepare("SELECT
                                                CONCAT(DATE_FORMAT(delivered_at, '%M'), ' ', YEAR(delivered_at)) AS month,
                                                COUNT(*) AS total_orders,
                                                SUM(total_price) AS total_revenue
                                            FROM orders_table
                                            WHERE YEAR(delivered_at) = ?
                                            AND MONTH(delivered_at) = ?
                                            AND order_status = 'Delivered'
                                            GROUP BY YEAR(delivered_at), MONTH(delivered_at)
                                            ");
            $getMonthlySales->bind_param("ii", $year, $month);
            $getMonthlySales->execute();

            $monthlySalesQueryResult = $getMonthlySales->get_result();

            $data = [];

            while($row = $monthlySalesQueryResult->fetch_assoc()) {
                $data[] = [
                    "month" => $row["month"],
                    "totalOrders" => $row["total_orders"],
                    "totalRevenue" => (float)$row["total_revenue"]
                ];
            }

            echo json_encode([
                "status" => true,
                "message" => "Data fetched successfully.",
                "data" => $data
            ]);
        }

        catch(mysqli_sql_exception $e) {
            echo json_encode([
                "success" => false,
                "message" => "Error fetching data: " . $e->getMessage()
            ]);
        }
    }

    else if($_SERVER["REQUEST_METHOD"] === "GET" && isset($_GET["getMonthlyTopProducts"])) {
        
        $month = isset($_GET["month"]) ? (int)$_GET["month"] : date("m");
        $year = isset($_GET["year"]) ? (int)$_GET["year"] : date("Y");

        try {
            $getTopProducts = $conn->prepare("SELECT
                                                COALESCE(p.feature_photo, 'default-product-image.png') AS 'product_image',
                                                p.product_name, p.product_price,
                                                COALESCE(c.category_name, 'N/A') AS 'category_name',
                                                SUM(oi.quantity) AS 'total_solds',
                                                SUM(oi.quantity * p.product_price) AS 'revenue'
                                            FROM products_table p
                                            LEFT JOIN ordered_items_table oi
                                            ON p.product_id = oi.product_id
                                            LEFT JOIN orders_table o
                                            ON oi.order_id = o.order_id
                                            LEFT JOIN categories_table c
                                            ON p.product_category = c.category_id
                                            WHERE MONTH(o.delivered_at) = ? 
                                            AND YEAR(o.delivered_at) = ?
                                            AND o.order_status = 'Delivered'
                                            GROUP BY p.product_id
                                            ORDER BY SUM(oi.quantity) DESC
                                            LIMIT 5
                                            ");
            $getTopProducts->bind_param("ii", $month, $year);
            $getTopProducts->execute();

            $topProductsResult = $getTopProducts->get_result();

            $data = [];

            while($row = $topProductsResult->fetch_assoc()) {
                $data[] = [
                    "productImage" => $row["product_image"],
                    "productName" => $row["product_name"],
                    "productPrice" => (float)$row["product_price"],
                    "categoryName" => $row["category_name"],
                    "totalSolds" => $row["total_solds"],
                    "totalRevenue" => (float)$row["revenue"]
                ];
            }

            echo json_encode([
                "status" => true,
                "message" => "Data fetched successfully.",
                "data" => $data
            ]);
        }

        catch(mysqli_sql_exception $e) {
            echo json_encode([
                "success" => false,
                "message" => "Error fetching data: " . $e->getMessage()
            ]);
        }
    }

    else if($_SERVER["REQUEST_METHOD"] === "GET" && isset($_GET["getMonthlySalesByYear"])) {

        $year = isset($_GET["year"]) ? (int)$_GET["year"] : date("Y");

        try {
            $getMonthlySalesByYear = $conn->prepare("SELECT
                                                    YEAR(delivered_at) as year,
                                                    MONTH(delivered_at) AS month_number,
                                                    DATE_FORMAT(delivered_at, '%M') month,
                                                    COUNT(*) AS total_orders
                                                FROM orders_table
                                                WHERE YEAR(delivered_at) = ?
                                                AND order_status = 'Delivered'
                                                GROUP BY YEAR(delivered_at), MONTH(delivered_at)
                                                ORDER BY month_number ASC;
                                            ");
            $getMonthlySalesByYear->bind_param("i", $year);
            $getMonthlySalesByYear->execute();

            $yearlySalesQueryResult = $getMonthlySalesByYear->get_result();

            $data = [];

            while($row = $yearlySalesQueryResult->fetch_assoc()) {
                $data[] = [
                    "year" => $row["year"],
                    "monthNumber" => $row["month_number"],
                    "month" => $row["month"],
                    "totalOrders" => $row["total_orders"],
                ];
            }

            echo json_encode([
                "status" => true,
                "message" => "Data fetched successfully.",
                "data" => $data
            ]);
        }

        catch(mysqli_sql_exception $e) {
            echo json_encode([
                "success" => false,
                "message" => "Error fetching data: " . $e->getMessage()
            ]);
        }
    }

    else if($_SERVER["REQUEST_METHOD"] === "GET" && isset($_GET["getMonthlyRevenueByYear"])) {

        $year = isset($_GET["year"]) ? (int)$_GET["year"] : date("Y");

        try {
            $getMonthlyRevenueByYear = $conn->prepare("SELECT
                                                    YEAR(delivered_at) as year,
                                                    MONTH(delivered_at) AS month_number,
                                                    DATE_FORMAT(delivered_at, '%M') month,
                                                    SUM(total_price) AS total_revenue
                                                FROM orders_table
                                                WHERE YEAR(delivered_at) = ?
                                                AND order_status = 'Delivered'
                                                GROUP BY YEAR(delivered_at), MONTH(delivered_at)
                                                ORDER BY month_number ASC;
                                            ");
            $getMonthlyRevenueByYear->bind_param("i", $year);
            $getMonthlyRevenueByYear->execute();

            $yearlyRevenueQueryResult = $getMonthlyRevenueByYear->get_result();

            $data = [];

            while($row = $yearlyRevenueQueryResult->fetch_assoc()) {
                $data[] = [
                    "year" => $row["year"],
                    "monthNumber" => $row["month_number"],
                    "month" => $row["month"],
                    "totalRevenue" => $row["total_revenue"],
                ];
            }

            echo json_encode([
                "status" => true,
                "message" => "Data fetched successfully.",
                "data" => $data
            ]);
        }

        catch(mysqli_sql_exception $e) {
            echo json_encode([
                "success" => false,
                "message" => "Error fetching data: " . $e->getMessage()
            ]);
        }
    }

    else {
        header("Location: ../index.php");
    }
?>