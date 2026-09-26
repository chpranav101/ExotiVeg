<?php

session_start();

require_once "includes/db.php";

$pageTitle = "My Orders | ExotiVeg";
$currentPage = "orders";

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
| Fetch Orders
|--------------------------------------------------------------------------
*/

$stmt = $conn->prepare("
    SELECT
        id,
        customer_name,
        customer_email,
        customer_phone,
        address,
        city,
        state,
        pincode,
        total_amount,
        payment_method,
        order_status,
        created_at
    FROM orders
    WHERE user_id = :user_id
    ORDER BY created_at DESC
");

$stmt->execute([
    ":user_id" => $userId
]);

$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);


/*
|--------------------------------------------------------------------------
| Success Message - Order Placed
|--------------------------------------------------------------------------
*/

$orderSuccess = isset($_GET["success"]) && $_GET["success"] == "1";
$successOrderId = $_GET["order_id"] ?? null;


/*
|--------------------------------------------------------------------------
| Success Message - Order Cancelled
|--------------------------------------------------------------------------
*/

$orderCancelled = isset($_GET["cancelled"]) && $_GET["cancelled"] == "1";
$cancelledOrderId = $_GET["order_id"] ?? null;


/*
|--------------------------------------------------------------------------
| Cancellation Error
|--------------------------------------------------------------------------
*/

$cancelError = isset($_GET["cancel_error"]) && $_GET["cancel_error"] == "1";


/*
|--------------------------------------------------------------------------
| Header
|--------------------------------------------------------------------------
*/

include "includes/header.php";

?>


<div class="container py-5">


    <!-- ==============================================================
         Page Heading
    ============================================================== -->

    <div class="text-center mb-5">

        <h1 class="fw-bold">

            <i class="bi bi-box-seam me-2 text-success"></i>

            My Orders

        </h1>

        <p class="text-muted">

            View your order history and order details.

        </p>

    </div>


    <!-- ==============================================================
         Order Placed Success Message
    ============================================================== -->

    <?php if ($orderSuccess): ?>

        <div class="alert alert-success shadow-sm">

            <i class="bi bi-check-circle-fill me-2"></i>

            <strong>
                Order placed successfully!
            </strong>

            <?php if ($successOrderId): ?>

                Your order ID is:

                <strong>
                    #<?php echo htmlspecialchars($successOrderId); ?>
                </strong>

            <?php endif; ?>

        </div>

    <?php endif; ?>


    <!-- ==============================================================
         Order Cancelled Success Message
    ============================================================== -->

    <?php if ($orderCancelled): ?>

        <div class="alert alert-success shadow-sm">

            <i class="bi bi-check-circle-fill me-2"></i>

            <strong>
                Order cancelled successfully!
            </strong>

            <?php if ($cancelledOrderId): ?>

                Order ID:

                <strong>
                    #<?php echo htmlspecialchars($cancelledOrderId); ?>
                </strong>

                has been cancelled.

            <?php endif; ?>

            <br>

            <small class="text-muted">

                The ordered product quantity has been returned to inventory.

            </small>

        </div>

    <?php endif; ?>


    <!-- ==============================================================
         Cancellation Error Message
    ============================================================== -->

    <?php if ($cancelError): ?>

        <div class="alert alert-danger shadow-sm">

            <i class="bi bi-exclamation-triangle-fill me-2"></i>

            <strong>
                Unable to cancel the order.
            </strong>

            <br>

            <small>
                This order may already be shipped, delivered, cancelled,
                or may not belong to your account.
            </small>

        </div>

    <?php endif; ?>


    <!-- ==============================================================
         No Orders
    ============================================================== -->

    <?php if (empty($orders)): ?>


        <div class="text-center py-5">

            <i
                class="bi bi-bag-x text-muted"
                style="font-size: 80px;"
            ></i>


            <h3 class="mt-4">

                No Orders Yet

            </h3>


            <p class="text-muted">

                You haven't placed any orders yet.

            </p>


            <a
                href="products.php"
                class="btn btn-success"
            >

                <i class="bi bi-shop me-2"></i>

                Start Shopping

            </a>

        </div>


    <?php else: ?>


        <!-- ==========================================================
             Orders List
        =========================================================== -->

        <?php foreach ($orders as $order): ?>


            <?php

            /*
            |--------------------------------------------------------------------------
            | Fetch Order Items
            |--------------------------------------------------------------------------
            */

            $itemStmt = $conn->prepare("
                SELECT
                    id,
                    product_id,
                    product_name,
                    quantity,
                    price,
                    subtotal
                FROM order_items
                WHERE order_id = :order_id
                ORDER BY id ASC
            ");

            $itemStmt->execute([
                ":order_id" => $order["id"]
            ]);

            $items = $itemStmt->fetchAll(PDO::FETCH_ASSOC);


            /*
            |--------------------------------------------------------------------------
            | Status Badge
            |--------------------------------------------------------------------------
            */

            $statusClass = "bg-warning text-dark";

            if ($order["order_status"] === "Delivered") {

                $statusClass = "bg-success";

            } elseif ($order["order_status"] === "Cancelled") {

                $statusClass = "bg-danger";

            } elseif ($order["order_status"] === "Processing") {

                $statusClass = "bg-primary";

            } elseif ($order["order_status"] === "Shipped") {

                $statusClass = "bg-info text-dark";

            }

            ?>


            <!-- ======================================================
                 Order Card
            ======================================================= -->

            <div class="card shadow-sm border-0 mb-4">


                <!-- ==================================================
                     Order Header
                =================================================== -->

                <div class="card-header bg-light">

                    <div class="row align-items-center">


                        <!-- Order Number + Date -->

                        <div class="col-md-6">

                            <strong>

                                Order
                                #<?php echo htmlspecialchars($order["id"]); ?>

                            </strong>


                            <br>


                            <small class="text-muted">

                                <?php

                                echo date(
                                    "d M Y, h:i A",
                                    strtotime($order["created_at"])
                                );

                                ?>

                            </small>

                        </div>


                        <!-- Status + Cancel Button -->

                        <div class="col-md-6 text-md-end mt-3 mt-md-0">


                            <!-- Status -->

                            <span
                                class="badge <?php echo $statusClass; ?> px-3 py-2"
                            >

                                <?php
                                echo htmlspecialchars(
                                    $order["order_status"]
                                );
                                ?>

                            </span>


                            <!-- ==================================================
                                 Cancel Order Button
                            =================================================== -->

                            <?php if (
                                $order["order_status"] === "Pending" ||
                                $order["order_status"] === "Processing"
                            ): ?>


                                <a
                                    href="cancel-order.php?id=<?php echo $order["id"]; ?>"
                                    class="btn btn-outline-danger btn-sm ms-2 mt-2 mt-md-0"
                                    onclick="return confirm('Are you sure you want to cancel this order?');"
                                >

                                    <i class="bi bi-x-circle me-1"></i>

                                    Cancel Order

                                </a>


                            <?php endif; ?>


                        </div>

                    </div>

                </div>


                <!-- ==================================================
                     Order Body
                =================================================== -->

                <div class="card-body">


                    <div class="row g-4">


                        <!-- =================================================
                             Products
                        ================================================== -->

                        <div class="col-lg-7">


                            <h5 class="mb-3">

                                <i
                                    class="bi bi-basket me-2 text-success"
                                ></i>

                                Order Items

                            </h5>


                            <?php foreach ($items as $item): ?>


                                <div
                                    class="d-flex justify-content-between align-items-center border-bottom py-3"
                                >


                                    <!-- Product -->

                                    <div>

                                        <strong>

                                            <?php

                                            echo htmlspecialchars(
                                                $item["product_name"]
                                            );

                                            ?>

                                        </strong>


                                        <br>


                                        <small class="text-muted">

                                            Quantity:

                                            <?php
                                            echo htmlspecialchars(
                                                $item["quantity"]
                                            );
                                            ?>

                                            ×

                                            ₹<?php

                                            echo number_format(
                                                $item["price"],
                                                2
                                            );

                                            ?>

                                        </small>

                                    </div>


                                    <!-- Item Subtotal -->

                                    <strong>

                                        ₹<?php

                                        echo number_format(
                                            $item["subtotal"],
                                            2
                                        );

                                        ?>

                                    </strong>


                                </div>


                            <?php endforeach; ?>


                        </div>


                        <!-- =================================================
                             Order Information
                        ================================================== -->

                        <div class="col-lg-5">


                            <h5 class="mb-3">

                                <i
                                    class="bi bi-info-circle me-2 text-success"
                                ></i>

                                Order Information

                            </h5>


                            <!-- Payment -->

                            <div class="mb-3">

                                <strong>
                                    Payment:
                                </strong>

                                <span class="text-muted">

                                    <?php

                                    echo htmlspecialchars(
                                        $order["payment_method"]
                                    );

                                    ?>

                                </span>

                            </div>


                            <!-- Delivery Address -->

                            <div class="mb-3">

                                <strong>
                                    Delivery Address:
                                </strong>


                                <p class="text-muted mb-0 mt-1">

                                    <?php

                                    echo nl2br(
                                        htmlspecialchars(
                                            $order["address"]
                                        )
                                    );

                                    ?>

                                    <br>


                                    <?php

                                    echo htmlspecialchars(
                                        $order["city"]
                                    );

                                    ?>,


                                    <?php

                                    echo htmlspecialchars(
                                        $order["state"]
                                    );

                                    ?>

                                    -


                                    <?php

                                    echo htmlspecialchars(
                                        $order["pincode"]
                                    );

                                    ?>

                                </p>

                            </div>


                            <hr>


                            <!-- Order Total -->

                            <div
                                class="d-flex justify-content-between align-items-center"
                            >

                                <strong>

                                    Order Total

                                </strong>


                                <strong class="text-success fs-5">

                                    ₹<?php

                                    echo number_format(
                                        $order["total_amount"],
                                        2
                                    );

                                    ?>

                                </strong>

                            </div>


                        </div>


                    </div>


                </div>


            </div>


        <?php endforeach; ?>


        <!-- ==========================================================
             Continue Shopping
        =========================================================== -->

        <div class="text-center mt-4 mb-4">

            <a
                href="products.php"
                class="btn btn-outline-success"
            >

                <i class="bi bi-shop me-2"></i>

                Continue Shopping

            </a>

        </div>


    <?php endif; ?>


</div>


<?php

include "includes/footer.php";

?>