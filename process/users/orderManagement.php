<?php
    require_once "../../config/conn.php";
    require_once "../../config/sweetAlert.php";
    require_once "../../config/validators.php";
    require_once "../../config/functions.php";
    require_once "../../includes/global/logger.php";

    if($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["addToCart"])) {

        $username = $_SESSION["username"];
        $productId = trim(base64_decode($_POST["productId"]));

        if(empty($username) || empty($productId)) {
            notification("error", "Invalid Product", "Invalid product! Please try again.");
            header("Location: " . $_SERVER["HTTP_REFERER"]);
            exit();
        }

        else {
            try {
                $conn->begin_transaction();

                $validateProduct = $conn->prepare("SELECT 
                                                    ct.*,
                                                    pt.product_name 
                                                FROM carts_table ct
                                                LEFT JOIN products_table pt
                                                ON ct.product_id = pt.product_id
                                                WHERE ct.added_by = ? AND ct.product_id = ? LIMIT 1");
                $validateProduct->bind_param("si", $username, $productId);
                $validateProduct->execute();

                $queryResult = $validateProduct->get_result();

                if($queryResult->num_rows === 1) {
                    $cartData = $queryResult->fetch_object();
                    $productQuantity = $cartData->quantity;

                    $newQuantity = $productQuantity + 1;

                    $updateCart = $conn->prepare("UPDATE carts_table
                                                SET quantity = ?
                                                WHERE product_id = ?
                                                AND added_by = ?");
                    $updateCart->bind_param("iis", $newQuantity, $productId, $username);
                    $updateCart->execute();
                }

                else {
                    $cartData = $queryResult->fetch_object();
                    $productQuantity = 1;

                    $addToCart = $conn->prepare("INSERT INTO carts_table(added_by, product_id, quantity)
                                                VALUES(?, ?, ?)");
                    $addToCart->bind_param("sii", $username, $productId, $productQuantity);
                    $addToCart->execute();
                }

                addUserLog($username, "Add to Cart", "Added a product to cart.");
                $conn->commit();

                notification("success", "Product Added to Cart", "Product added to cart!");
                header("Location: " . $_SERVER["HTTP_REFERER"]);
                exit();                  
            }

            catch(mysqli_sql_exception $e) {
                $conn->rollback();
                notification("error", "Invalid Product", "Something went wrong! Please try again.");
                header("Location: " . $_SERVER["HTTP_REFERER"]);
                exit();   
            }
        }
    }

    else if(isset($_GET["removeProductFromCart"])) {

        $username = $_SESSION["username"];
        $cartId = base64_decode($_GET["cartId"]);
        
        if(empty($username) || empty($cartId)) {
            notification("error", "Invalid Cart", "Invalid cart item! Please try again.");
            header("Location: " . $_SERVER["HTTP_REFERER"]);
            exit();
        }

        else {
            try {
                $conn->begin_transaction();

                $validateCart = $conn->prepare("SELECT * FROM carts_table WHERE cart_id = ? AND added_by = ? LIMIT 1");
                $validateCart->bind_param("is", $cartId, $username);
                $validateCart->execute();

                $queryResult = $validateCart->get_result();

                if($queryResult->num_rows === 1) {
                    $removeProduct = $conn->prepare("DELETE FROM carts_table WHERE cart_id = ?");
                    $removeProduct->bind_param("i", $cartId);
                    $removeProduct->execute();

                    addUserLog($username, "Removed a Product", "Removed a product from cart");
                    $conn->commit();

                    notification("success", "Product Removed", "Product removed from cart!");
                    header("Location: " . $_SERVER["HTTP_REFERER"]);
                    exit();
                }

                else {
                    $conn->rollback();
                    notification("error", "Invalid Cart", "Invalid cart item! Please try again.");
                    header("Location: " . $_SERVER["HTTP_REFERER"]);
                    exit();
                }
            }

            catch(mysqli_sql_exception $e) {
                $conn->rollback();
                notification("error", "Invalid Cart", "Something went wrong! Please try again.");
                header("Location: " . $_SERVER["HTTP_REFERER"]);
                exit();
            }
        }
    }

    else if($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["placeOrder"])) {
        
        $username = $_SESSION["username"];
        $totalAmount = floatval($_POST["totalAmount"]);
        $addressId = trim($_POST["addressId"]);

        if(empty($username) || empty ($totalAmount) || empty($addressId)) {
            notification("error", "Invalid Order", "Invalid order! Please try again.");
            header("Location: " . $_SERVER["HTTP_REFERER"]);
            exit();
        }

        $checkedOutItems = json_decode($_POST["checkedOutItems"], true);
        $orderId = "ORD" . time() . rand(100, 999);
        $notes = htmlspecialchars($_POST["otherNotes"]);
        $paymentMethod = "Cash on Delivery";

        $validatedItems = [];
        $validatedTotalAmount = 0;

        try {
            $conn->begin_transaction();

            $validateAddress = $conn->prepare("SELECT * FROM address_table WHERE address_id = ? AND username = ? LIMIT 1");
            $validateAddress->bind_param("is", $addressId, $username);
            $validateAddress->execute();

            $validateAddressResult = $validateAddress->get_result();
            if($validateAddressResult->num_rows <= 0) {
                $conn->rollback();
                notification("error", "Invalid Order", "Invalid address! Please try again.");
                header("Location: ../../users/home.php?page=cart");
                exit();
            }

            $validateProduct = $conn->prepare("SELECT * FROM products_table WHERE product_id = ? LIMIT 1");

            foreach($checkedOutItems as $itemData) {
                $productId = intval($itemData["productId"]);
                $quantity = intval($itemData["quantity"]);

                $validateProduct->bind_param("i", $productId);
                $validateProduct->execute();

                $productQueryResult = $validateProduct->get_result();

                if($productQueryResult->num_rows !== 1) {
                    $conn->rollback();
                    notification("error", "Invalid Order", "Invalid product! Please try again.");
                    header("Location: ../../users/home.php?page=cart");
                    exit();
                }

                $productData = $productQueryResult->fetch_array();

                if($productData["product_price"] !== $itemData["price"]) {
                    $conn->rollback();
                    notification("error", "Invalid Order", "Invalid product! Please try again.");
                    header("Location: ../../users/home.php?page=cart");
                    exit();   
                }

                $validatedItemTotal = $productData["product_price"] * $quantity;
                $validatedTotalAmount += $validatedItemTotal;

                $validatedItems[] = [
                    "productId" => $productData["product_id"],
                    "quantity" => $quantity,
                    "priceEach" => $productData["product_price"],
                    "totalPrice" => $validatedItemTotal
                ];
            }

            if($totalAmount !== $validatedTotalAmount) {
                $conn->rollback();
                notification("error", "Invalid Order", "Invalid total amount! Please try again.");
                header("Location: ../../users/home.php?page=cart");
                exit();
            }

            // Place Order
            $placeOrder = $conn->prepare("INSERT INTO orders_table(order_id, ordered_by, delivery_address, total_price, notes, payment_method)
                                        VALUES(?, ?, ?, ?, ?, ?)");
            $placeOrder->bind_param("ssidss", $orderId, $username, $addressId, $validatedTotalAmount, $notes, $paymentMethod);
            $placeOrder->execute();

            // Order Items
            $placeOrderItems = $conn->prepare("INSERT INTO ordered_items_table(order_id, product_id, quantity, price_each, total_price)
                                            VALUES(?, ?, ?, ?, ?)");
            
            forEach($validatedItems as $orderedItem) {
                $placeOrderItems->bind_param(
                    "siidd",
                    $orderId,
                    $orderedItem["productId"],
                    $orderedItem["quantity"],
                    $orderedItem["priceEach"],
                    $orderedItem["totalPrice"]
                );

                $placeOrderItems->execute();

                $deleteItemFromCart = $conn->prepare("DELETE FROM carts_table WHERE product_id = ? AND added_by = ?");
                $deleteItemFromCart->bind_param("is", $orderedItem["productId"], $username);
                $deleteItemFromCart->execute();
            }

            addUserLog($username, "Placed an Order", "Placed an order: " . $orderId);

            $conn->commit();

            notification("success", "Order Placed", "Your order has been successfully placed!");
            header("Location: ../../users/home.php?page=profile&ordersTab=true");
            exit();
        }

        catch(mysqli_sql_exception $e) {
            $conn->rollback();
            notification("error", "Invalid Checkout", "Something went wrong! Please try again." . $e->getMessage());
            header("Location: ../../users/home.php?page=cart");
            exit();
        }
    }

    else if($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["cancelOrder"])) {
        
        $username = $_SESSION["username"];
        $orderId = htmlspecialchars(base64_decode($_POST["orderId"]));
        $reasonForCancelling = htmlspecialchars($_POST["reasonForCancelling"]);

        if(empty($username) || empty($orderId)) {
            notification("error", "Invalid Order", "Invalid order! Please try again.");
            header("Location: ../../users/home.php?page=profile&ordersTab=true");
            exit();
        }

        else {
            try {
                $conn->begin_transaction();

                $validateOrder = $conn->prepare("SELECT * FROM orders_table WHERE order_id = ? AND ordered_by = ? LIMIT 1");
                $validateOrder->bind_param("ss", $orderId, $username);
                $validateOrder->execute();

                $orderQueryResult = $validateOrder->get_result();

                if($orderQueryResult->num_rows === 1) {
                    $cancelOrder = $conn->prepare("UPDATE orders_table
                                                SET order_status = 'Cancelled'
                                                WHERE order_id = ? AND ordered_by = ?");
                    $cancelOrder->bind_param("ss", $orderId, $username);
                    $cancelOrder->execute();

                    $addCancelOrderReason = $conn->prepare("INSERT INTO cancelled_orders_table(order_id, cancel_reason) VALUES(?, ?)");
                    $addCancelOrderReason->bind_param("ss", $orderId, $reasonForCancelling);
                    $addCancelOrderReason->execute();

                    addUserLog($username, "Cancelled an Order", "Cancelled an order: " . $orderId . ". Reason: " . $reasonForCancelling);

                    $conn->commit();

                    notification("error", "Cancelled Order", "Order cancelled! You can re-order it again via Cancelled Orders tab.");
                    header("Location: ../../users/home.php?page=profile&cancelledOrdersTab=true");
                    exit();
                }

                else {
                    notification("error", "Invalid Order", "Invalid order! Please try again.");
                    header("Location: ../../users/home.php?page=profile&ordersTab=true");
                    exit();
                }
            }

            catch(mysqli_sql_exception $e) {
                $conn->rollback();
                notification("error", "Invalid Order", "Something went wrong! Please try again.");
                header("Location: ../../users/home.php?page=profile&ordersTab=true");
                exit();
            }
        }
    }

    else if($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["placeOrderAgain"])) {
        
        $username = $_SESSION["username"];
        $orderId = htmlspecialchars($_POST["orderId"]);
        $addressId = trim($_POST["addressId"]);
        $paymentMethod = "Cash on Delivery";
        $notes = htmlspecialchars($_POST["otherNotes"]);

        if(empty($username) || empty ($orderId) || empty($addressId)) {
            notification("error", "Invalid Order", "Invalid order! Please try again.");
            header("Location: ../../users/home.php?page=profile&cancelledOrdersTab=true");
            exit();
        }

        try {
            $conn->begin_transaction();

            $validateAddress = $conn->prepare("SELECT * FROM address_table WHERE address_id = ? AND username = ? LIMIT 1");
            $validateAddress->bind_param("is", $addressId, $username);
            $validateAddress->execute();

            $validateAddressResult = $validateAddress->get_result();

            if($validateAddressResult->num_rows <= 0) {
                $conn->rollback();
                notification("error", "Invalid Order", "Invalid address! Please try again.");
                header("Location: ../../users/home.php?page=profile&cancelledOrdersTab=true");
                exit();
            }

            $validateOrder = $conn->prepare("SELECT * FROM orders_table WHERE order_id = ? AND ordered_by = ? LIMIT 1");
            $validateOrder->bind_param("ss", $orderId, $username);
            $validateOrder->execute();

            $orderQueryResult = $validateOrder->get_result();

            if($orderQueryResult->num_rows <= 0) {
                $conn->rollback();
                notification("error", "Invalid Order", "Invalid order! Please try again.");
                header("Location: ../../users/home.php?page=profile&cancelledOrdersTab=true");
                exit();
            }

            else {
                $updateOrderDetails = $conn->prepare("UPDATE orders_table
                                                    SET delivery_address = ?,
                                                    notes = ?,
                                                    payment_method = ?,
                                                    order_status = 'Pending',
                                                    ordered_at = CURRENT_TIMESTAMP()
                                                    WHERE order_id = ? AND ordered_by = ?
                                                    ");
                $updateOrderDetails->bind_param("issss", $addressId, $notes, $paymentMethod, $orderId, $username);
                $updateOrderDetails->execute();

                addUserLog($username, "Placed Order Again", "Placed an order again: " . $orderId);
                $conn->commit();

                notification("success", "Order Placed", "Your order has been successfully placed!");
                header("Location: ../../users/home.php?page=profile&ordersTab=true");
                exit();
            }
        }

        catch(mysqli_sql_exception $e) {
            $conn->rollback();
            notification("error", "Invalid Order", "Something went wrong! Please try again.");
            header("Location: ../../users/home.php?page=profile&cancelledOrdersTab=true");
            exit();
        }
    }

    else if($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["markAsRead"])) {
        
        $username = $_SESSION["username"];
        $inboxId = base64_decode($_POST["inboxId"]);

        if(empty($username) || empty($inboxId)) {
            header("Location: ../../users/home.php?page=profile&inboxTab=true");
            exit();
        }

        try {
            $conn->begin_transaction();

            $markAsRead = $conn->prepare("UPDATE inbox_table
                                        SET is_read = 1
                                        WHERE inbox_id = ? AND recipient = ?
                                        ");
            $markAsRead->bind_param("is", $inboxId, $username);
            $markAsRead->execute();

            $conn->commit();

            header("Location: ../../users/home.php?page=profile&inboxTab=true");
            exit();
        }

        catch(mysqli_sql_exception $e) {
            $conn->rollback();

            header("Location: ../../users/home.php?page=profile&inboxTab=true");
            exit();
        }
    }

    else if($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["deleteInbox"])) {
        
        $username = $_SESSION["username"];
        $inboxId = base64_decode($_POST["inboxId"]);

        if(empty($username) || empty($inboxId)) {
            header("Location: ../../users/home.php?page=profile&inboxTab=true");
            exit();
        }

        try {
            $conn->begin_transaction();

            $deleteInbox = $conn->prepare("DELETE FROM inbox_table
                                        WHERE inbox_id = ? AND recipient = ?
                                        ");
            $deleteInbox->bind_param("is", $inboxId, $username);
            $deleteInbox->execute();

            addUserLog($username, "Deleted a Message", "Deleted a message from inbox");

            $conn->commit();

            header("Location: ../../users/home.php?page=profile&inboxTab=true");
            exit();
        }

        catch(mysqli_sql_exception $e) {
            $conn->rollback();

            header("Location: ../../users/home.php?page=profile&inboxTab=true");
            exit();
        }
    }
    
    else {
        header("Location: ../../index.php");
        exit();
    }
?>