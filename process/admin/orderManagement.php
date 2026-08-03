<?php
    require_once "../../config/conn.php";
    require_once "../../config/sweetAlert.php";
    require_once "../../config/validators.php";
    require_once "../../config/functions.php";
    require_once "../../includes/global/logger.php";
    require_once "../../includes/global/inbox.php";


    if($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["updateOrderStatus"])) {
        
        $username = $_SESSION["username"];
        $orderId = htmlspecialchars($_POST["orderId"]);
        $orderStatus = htmlspecialchars($_POST["orderStatus"]);
        $currentStatus = htmlspecialchars($_POST["currentStatus"]);
        $userType = strtolower($_SESSION["userType"]);

        if(in_array($userType, ["admin", "staff"])) {
            $userType = "admin";
        }

        if(empty($username) || empty($orderId) || empty($orderStatus)) {
            notification("error", "Invalid Update", "Invalid update! Please try again.");
            header("Location: " . $_SERVER["HTTP_REFERER"]);
            exit();
        }

        else if(!validateOrderStatus($orderStatus)) {
            notification("error", "Invalid Status", "Invalid status! Please try again.");
            header("Location: " . $_SERVER["HTTP_REFERER"]);
            exit();
        }


        else {
            try {
                $validateOrder = $conn->prepare("SELECT * FROM orders_table WHERE order_id = ? LIMIT 1");
                $validateOrder->bind_param("s", $orderId);
                $validateOrder->execute();

                $orderQueryResult = $validateOrder->get_result();

                if($orderQueryResult->num_rows === 1) {
                    $orderData = $orderQueryResult->fetch_object();
                    $orderedBy = $orderData->ordered_by;

                    if($currentStatus !==  "Preparing Order" && $orderStatus === "Preparing Order") {
                        
                        $checkRequiredIngredients = $conn->prepare("SELECT
                                                                        pi.ingredient_id,
                                                                        SUM(oi.quantity * pi.quantity) AS total_required
                                                                    FROM ordered_items_table oi
                                                                    LEFT JOIN product_ingredients_table pi
                                                                    ON oi.product_id = pi.product_id
                                                                    WHERE oi.order_id = ?
                                                                    GROUP BY pi.ingredient_id");
                        $checkRequiredIngredients->bind_param("s", $orderId);
                        $checkRequiredIngredients->execute();

                        $requiredIngredientsResult = $checkRequiredIngredients->get_result();

                        while($ingredientsData = $requiredIngredientsResult->fetch_array()) {

                            $requiredIngredients = [];

                            if(empty($ingredientsData["ingredient_id"])) {
                                continue;
                            }

                            $ingredientId = $ingredientsData["ingredient_id"];
                            $totalRequired = $ingredientsData["total_required"];

                            $checkIngredientStock = $conn->prepare("SELECT
                                                                        ingredient_name,
                                                                        amount
                                                                    FROM ingredients_table
                                                                    WHERE ingredient_id = ?");
                            $checkIngredientStock->bind_param("i", $ingredientId);
                            $checkIngredientStock->execute();

                            $stockResult = $checkIngredientStock->get_result();
                            $ingredientStock = $stockResult->fetch_assoc();

                            if($ingredientStock["amount"] < $totalRequired) {
                                $conn->rollback();

                                notification("error", "Insufficient Stock", "Insufficient stock for: " . $ingredientStock["ingredient_name"]);
                                header("Location: " . $_SERVER["HTTP_REFERER"]);
                                exit();
                            }

                            $requiredIngredients[] = [
                                "ingredientId" => $ingredientId,
                                "totalRequired" => $totalRequired
                            ];

                            $deductStock = $conn->prepare("UPDATE ingredients_table
                                                        SET amount = amount - ?
                                                        WHERE ingredient_id = ?");
                            
                            foreach($requiredIngredients as $ingredient) {
                                $deductStock->bind_param("di", $ingredient["totalRequired"], $ingredient["ingredientId"]);

                                $deductStock->execute();
                            }
                        }
                    }

                    $messageUpdate = createInbox($orderStatus, $orderId);

                    $updateOrderStatus = $conn->prepare("UPDATE orders_table
                                                        SET order_status = ?,
                                                        processed_by = ?
                                                    WHERE order_id = ?
                                                    ");
                    $updateOrderStatus->bind_param("sss", $orderStatus, $username, $orderId);
                    $updateOrderStatus->execute();

                    sendUserMessage($orderedBy, $messageUpdate["title"], $messageUpdate["message"], $username);
                    addUserLog($username, "Update Order", "Updated order: " . $orderId . " to " . $orderStatus);

                    if($orderStatus === "Delivered") {
                        $getOrderItems = $conn->prepare("SELECT * FROM ordered_items_table WHERE order_id = ?");
                        $getOrderItems->bind_param("s", $orderId);
                        $getOrderItems->execute();

                        $orderItemsQueryResult = $getOrderItems->get_result();

                        while($orderItem = $orderItemsQueryResult->fetch_array()) {
                            $productId = $orderItem["product_id"];
                            $quantity = $orderItem["quantity"];

                            $updateProductSolds = $conn->prepare("UPDATE products_table
                                                                SET product_solds = product_solds + ?
                                                                WHERE product_id = ?");
                            $updateProductSolds->bind_param("ii", $quantity, $productId);
                            $updateProductSolds->execute();
                        }

                        $updateDeliveredAt = $conn->prepare("UPDATE orders_table SET delivered_at = CURRENT_TIMESTAMP() WHERE order_id = ?");
                        $updateDeliveredAt->bind_param("s", $orderId);
                        $updateDeliveredAt->execute();

                        $headerLocation = "../../$userType/home.php?page=completed-orders";
                    }

                    else {
                        $headerLocation = $_SERVER["HTTP_REFERER"];
                    }

                    $conn->commit();

                    notification("info", "Status Updated", "Order Status Updated");
                    header("Location: " . $headerLocation);
                    exit();
                }   

                else {
                    notification("error", "Invalid Order", "Invalid order! Please try again.");
                    header("Location: " . $_SERVER["HTTP_REFERER"]);
                    exit();
                }
            }

            catch(mysqli_sql_exception $e) {
                notification("error", "Invalid Update", "Invalid update! Please try again." . $e->getMessage());
                header("Location: " . $_SERVER["HTTP_REFERER"]);
                exit();
            }
        }
        
        
    }

    else if($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["assignRider"])) {
        
        $username = $_SESSION["username"];
        $riderId = htmlspecialchars($_POST["riderId"]);
        $transportationType = htmlspecialchars($_POST["transportationType"]);
        $orderId = htmlspecialchars($_POST["orderId"]);

        if(empty($username) || empty($orderId) || empty($riderId) || empty($transportationType)) {
            notification("error", "Invalid Update", "Invalid update! Please try again.");
            header("Location: " . $_SERVER["HTTP_REFERER"]);
            exit();
        }

        else if(!validateTransportationType($transportationType)) {
            notification("error", "Invalid Update", "Invalid update! Please try again.");
            header("Location: " . $_SERVER["HTTP_REFERER"]);
            exit();
        }

        else {
            try {
                $conn->begin_transaction();

                $validateRider = $conn->prepare("SELECT * FROM users_table WHERE username = ? AND user_type = 'Rider' LIMIT 1");
                $validateRider->bind_param("s", $riderId);
                $validateRider->execute();

                $riderQueryResult = $validateRider->get_result();

                if($riderQueryResult->num_rows === 1) {
                    $riderData = $riderQueryResult->fetch_object();
                    $fullName = $riderData->first_name . " " . $riderData->last_name;

                    $updateOrderRider = $conn->prepare("UPDATE orders_table
                                                    SET delivered_by = ?, transportation_type = ?
                                                    WHERE order_id = ?");
                    $updateOrderRider->bind_param("sss", $riderId, $transportationType, $orderId);
                    $updateOrderRider->execute();

                    addUserLog($username, "Update Order", "Added a rider to order: " . $orderId);

                    $conn->commit();

                    notification("success", "Update Complete", "Assigned rider to order successfully!");
                    header("Location: " . $_SERVER["HTTP_REFERER"]);
                    exit();

                }

                else {
                    notification("error", "Invalid Update", "Invalid rider! Please try again.");
                    header("Location: " . $_SERVER["HTTP_REFERER"]);
                    exit();
                }
            }

            catch(mysqli_sql_exception $e) {
               $conn->rollback();
               notification("error", "Error Occured", "Something went wrong! Please try again.");
                header("Location: " . $_SERVER["HTTP_REFERER"]);
                exit();
            }
        }
    }

    else {
        header("Location: ../../index.php");
        exit();
    }
?>