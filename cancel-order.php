<?php

session_start();

require_once "includes/db.php";

/*
|--------------------------------------------------------------------------
| Check Login
|--------------------------------------------------------------------------
*/

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$userId = $_SESSION["user_id"];

/*
|--------------------------------------------------------------------------
| Get Order ID
|--------------------------------------------------------------------------
*/

$orderId = $_GET["id"] ?? 0;

if (!is_numeric($orderId) || $orderId <= 0) {
    header("Location: orders.php");
    exit;
}

$orderId = (int)$orderId;


/*
|--------------------------------------------------------------------------
| Start Database Transaction
|--------------------------------------------------------------------------
*/

try {

    $conn->beginTransaction();


    /*
    |--------------------------------------------------------------------------
    | Get Order
    |--------------------------------------------------------------------------
    | Make sure the order belongs to the logged-in customer.
    */

    $orderStmt = $conn->prepare("
        SELECT
            id,
            user_id,
            order_status
        FROM orders
        WHERE id = :order_id
        AND user_id = :user_id
        LIMIT 1
        FOR UPDATE
    ");

    $orderStmt->execute([
        ":order_id" => $orderId,
        ":user_id" => $userId
    ]);

    $order = $orderStmt->fetch(PDO::FETCH_ASSOC);


    /*
    |--------------------------------------------------------------------------
    | Order Not Found
    |--------------------------------------------------------------------------
    */

    if (!$order) {

        $conn->rollBack();

        header("Location: orders.php");
        exit;
    }


    /*
    |--------------------------------------------------------------------------
    | Check Order Status
    |--------------------------------------------------------------------------
    |
    | Customer can cancel only Pending or Processing orders.
    |
    */

    if (
        $order["order_status"] !== "Pending" &&
        $order["order_status"] !== "Processing"
    ) {

        $conn->rollBack();

        header("Location: orders.php?cancel_error=1");
        exit;
    }


    /*
    |--------------------------------------------------------------------------
    | Get Order Items
    |--------------------------------------------------------------------------
    */

    $itemStmt = $conn->prepare("
        SELECT
            product_id,
            quantity
        FROM order_items
        WHERE order_id = :order_id
    ");

    $itemStmt->execute([
        ":order_id" => $orderId
    ]);

    $items = $itemStmt->fetchAll(PDO::FETCH_ASSOC);


    /*
    |--------------------------------------------------------------------------
    | Restore Product Stock
    |--------------------------------------------------------------------------
    */

    foreach ($items as $item) {

        /*
        |--------------------------------------------------------------------------
        | Check Product Exists
        |--------------------------------------------------------------------------
        */

        if (empty($item["product_id"])) {
            continue;
        }


        /*
        |--------------------------------------------------------------------------
        | Add Ordered Quantity Back To Stock
        |--------------------------------------------------------------------------
        */

        $stockStmt = $conn->prepare("
            UPDATE products
            SET stock_quantity = stock_quantity + :quantity
            WHERE id = :product_id
        ");

        $stockStmt->execute([
            ":quantity" => $item["quantity"],
            ":product_id" => $item["product_id"]
        ]);
    }


    /*
    |--------------------------------------------------------------------------
    | Update Order Status
    |--------------------------------------------------------------------------
    */

    $updateStmt = $conn->prepare("
        UPDATE orders
        SET
            order_status = 'Cancelled',
            status = 'Cancelled'
        WHERE id = :order_id
        AND user_id = :user_id
    ");

    $updateStmt->execute([
        ":order_id" => $orderId,
        ":user_id" => $userId
    ]);


    /*
    |--------------------------------------------------------------------------
    | Commit Transaction
    |--------------------------------------------------------------------------
    */

    $conn->commit();


    /*
    |--------------------------------------------------------------------------
    | Redirect To Orders
    |--------------------------------------------------------------------------
    */

    header("Location: orders.php?cancelled=1&order_id=" . $orderId);
    exit;


} catch (Exception $e) {

    /*
    |--------------------------------------------------------------------------
    | Rollback If Something Goes Wrong
    |--------------------------------------------------------------------------
    */

    if ($conn->inTransaction()) {
        $conn->rollBack();
    }

    header("Location: orders.php?cancel_error=1");
    exit;
}

?>