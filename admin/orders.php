<?php

session_start();

require_once "../includes/db.php";


/* =====================================================
   PAGE SETTINGS
===================================================== */

$pageTitle = "Manage Orders | ExotiVeg";
$currentPage = "orders";


/* =====================================================
   ADMIN AUTHENTICATION
===================================================== */

if (
    !isset($_SESSION["user_id"]) ||
    !isset($_SESSION["user_role"]) ||
    $_SESSION["user_role"] !== "admin"
) {
    header("Location: ../login.php");
    exit;
}


/* =====================================================
   UPDATE ORDER STATUS
===================================================== */

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if (isset($_POST["update_status"])) {

        $orderId = (int) ($_POST["order_id"] ?? 0);
        $newStatus = trim($_POST["status"] ?? "");


        $allowedStatuses = [
            "Pending",
            "Processing",
            "Shipped",
            "Delivered"
        ];


        if (
            $orderId > 0 &&
            in_array($newStatus, $allowedStatuses, true)
        ) {

            /* =================================================
               CHECK CURRENT ORDER STATUS
            ================================================= */

            $checkStmt = $conn->prepare("
                SELECT status
                FROM orders
                WHERE id = :id
            ");

            $checkStmt->execute([
                ":id" => $orderId
            ]);

            $currentOrder = $checkStmt->fetch(PDO::FETCH_ASSOC);


            if (!$currentOrder) {

                header("Location: orders.php?error=1");
                exit;
            }


            /* =================================================
               PROTECT CANCELLED AND DELIVERED ORDERS
            ================================================= */

            if (
                $currentOrder["status"] === "Cancelled" ||
                $currentOrder["status"] === "Delivered"
            ) {

                header("Location: orders.php?error=1");
                exit;
            }


            try {

                /*
                 * Keep both status columns synchronized.
                 */

                $stmt = $conn->prepare("
                    UPDATE orders
                    SET
                        status = :status,
                        order_status = :order_status
                    WHERE id = :id
                ");

                $stmt->execute([
                    ":status" => $newStatus,
                    ":order_status" => $newStatus,
                    ":id" => $orderId
                ]);

                header("Location: orders.php?updated=1");
                exit;

            } catch (PDOException $e) {

                header("Location: orders.php?error=1");
                exit;
            }
        }
    }
}


/* =====================================================
   FETCH ALL ORDERS
===================================================== */

$stmt = $conn->prepare("
    SELECT
        id,
        user_id,
        customer_name,
        customer_email,
        customer_phone,
        address,
        city,
        state,
        pincode,
        total_amount,
        status,
        payment_method,
        order_status,
        created_at
    FROM orders
    ORDER BY created_at DESC
");

$stmt->execute();

$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);


/* =====================================================
   FETCH ORDER ITEMS
===================================================== */

$orderItems = [];

foreach ($orders as $order) {

    $itemStmt = $conn->prepare("
        SELECT
            order_items.id,
            order_items.product_id,
            order_items.quantity,
            order_items.price,
            products.name AS product_name,
            products.image
        FROM order_items
        LEFT JOIN products
            ON order_items.product_id = products.id
        WHERE order_items.order_id = :order_id
    ");

    $itemStmt->execute([
        ":order_id" => $order["id"]
    ]);

    $orderItems[$order["id"]] = $itemStmt->fetchAll(PDO::FETCH_ASSOC);
}


/* =====================================================
   STATUS BADGE FUNCTION
===================================================== */

function getStatusBadgeClass($status)
{
    switch ($status) {

        case "Pending":
            return "bg-warning text-dark";

        case "Processing":
            return "bg-info text-dark";

        case "Shipped":
            return "bg-primary";

        case "Delivered":
            return "bg-success";

        case "Cancelled":
            return "bg-danger";

        default:
            return "bg-secondary";
    }
}


/* =====================================================
   ADMIN HEADER
===================================================== */

require_once "includes/admin_header.php";

?>


<div class="container py-4">


    <!-- =================================================
         PAGE HEADER
    ================================================== -->

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4">

        <div>

            <h2 class="fw-bold mb-1">

                <i class="bi bi-cart-check text-success me-2"></i>

                Manage Orders

            </h2>

            <p class="text-muted mb-0">

                View customer orders and manage order status.

            </p>

        </div>


        <div class="mt-3 mt-md-0">

            <span class="badge bg-success fs-6">

                <?php echo count($orders); ?>

                Orders

            </span>

        </div>

    </div>


    <!-- =================================================
         SUCCESS MESSAGE
    ================================================== -->

    <?php if (isset($_GET["updated"])): ?>

        <div
            class="alert alert-success alert-dismissible fade show"
            role="alert"
        >

            <i class="bi bi-check-circle me-2"></i>

            Order status updated successfully.

            <button
                type="button"
                class="btn-close"
                data-bs-dismiss="alert"
            ></button>

        </div>

    <?php endif; ?>


    <!-- =================================================
         ERROR MESSAGE
    ================================================== -->

    <?php if (isset($_GET["error"])): ?>

        <div
            class="alert alert-danger alert-dismissible fade show"
            role="alert"
        >

            <i class="bi bi-exclamation-triangle me-2"></i>

            Unable to update the order status.

            <button
                type="button"
                class="btn-close"
                data-bs-dismiss="alert"
            ></button>

        </div>

    <?php endif; ?>


    <!-- =================================================
         ORDERS TABLE
    ================================================== -->

    <div class="card border-0 shadow-sm">

        <div class="card-body p-0">

            <?php if (empty($orders)): ?>

                <!-- EMPTY STATE -->

                <div class="text-center py-5">

                    <i class="bi bi-cart-x display-4 text-muted"></i>

                    <h5 class="mt-3">
                        No Orders Found
                    </h5>

                    <p class="text-muted mb-0">
                        Customer orders will appear here.
                    </p>

                </div>

            <?php else: ?>

                <div class="table-responsive">

                    <table class="table table-hover align-middle mb-0">

                        <thead class="table-light">

                            <tr>

                                <th class="px-3">
                                    Order ID
                                </th>

                                <th>
                                    Customer
                                </th>

                                <th>
                                    Date
                                </th>

                                <th>
                                    Payment
                                </th>

                                <th>
                                    Total
                                </th>

                                <th>
                                    Status
                                </th>

                                <th class="text-center">
                                    Action
                                </th>

                            </tr>

                        </thead>


                        <tbody>

                        <?php foreach ($orders as $order): ?>

                            <tr>

                                <!-- ORDER ID -->

                                <td class="px-3">

                                    <strong>

                                        #<?php echo (int) $order["id"]; ?>

                                    </strong>

                                </td>


                                <!-- CUSTOMER -->

                                <td>

                                    <div class="fw-semibold">

                                        <?php
                                        echo htmlspecialchars(
                                            $order["customer_name"]
                                        );
                                        ?>

                                    </div>

                                    <small class="text-muted">

                                        <?php
                                        echo htmlspecialchars(
                                            $order["customer_email"]
                                        );
                                        ?>

                                    </small>

                                </td>


                                <!-- DATE -->

                                <td>

                                    <?php
                                    echo date(
                                        "d M Y",
                                        strtotime($order["created_at"])
                                    );
                                    ?>

                                    <br>

                                    <small class="text-muted">

                                        <?php
                                        echo date(
                                            "h:i A",
                                            strtotime($order["created_at"])
                                        );
                                        ?>

                                    </small>

                                </td>


                                <!-- PAYMENT -->

                                <td>

                                    <span class="badge bg-light text-dark border">

                                        <i class="bi bi-cash-coin me-1"></i>

                                        <?php
                                        echo htmlspecialchars(
                                            $order["payment_method"]
                                        );
                                        ?>

                                    </span>

                                </td>


                                <!-- TOTAL -->

                                <td>

                                    <strong class="text-success">

                                        ₹<?php
                                        echo number_format(
                                            $order["total_amount"],
                                            2
                                        );
                                        ?>

                                    </strong>

                                </td>


                                <!-- STATUS -->

                                <td>

                                    <span
                                        class="badge <?php echo getStatusBadgeClass($order["status"]); ?>"
                                    >

                                        <?php
                                        echo htmlspecialchars(
                                            $order["status"]
                                        );
                                        ?>

                                    </span>

                                </td>


                                <!-- ACTION -->

                                <td class="text-center">

                                    <button
                                        type="button"
                                        class="btn btn-outline-success btn-sm"
                                        data-bs-toggle="modal"
                                        data-bs-target="#orderModal<?php echo (int) $order["id"]; ?>"
                                    >

                                        <i class="bi bi-eye me-1"></i>

                                        View

                                    </button>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                        </tbody>

                    </table>

                </div>

            <?php endif; ?>

        </div>

    </div>


    <!-- =================================================
         ORDER DETAILS MODALS

         IMPORTANT:
         These modals are OUTSIDE the table.
    ================================================== -->

    <?php foreach ($orders as $order): ?>

        <div
            class="modal fade"
            id="orderModal<?php echo (int) $order["id"]; ?>"
            tabindex="-1"
            aria-labelledby="orderModalLabel<?php echo (int) $order["id"]; ?>"
            aria-hidden="true"
        >

            <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">

                <div class="modal-content">


                    <!-- MODAL HEADER -->

                    <div class="modal-header">

                        <h5
                            class="modal-title"
                            id="orderModalLabel<?php echo (int) $order["id"]; ?>"
                        >

                            <i class="bi bi-receipt text-success me-2"></i>

                            Order #<?php echo (int) $order["id"]; ?>

                        </h5>


                        <button
                            type="button"
                            class="btn-close"
                            data-bs-dismiss="modal"
                            aria-label="Close"
                        ></button>

                    </div>


                    <!-- MODAL BODY -->

                    <div class="modal-body">


                        <!-- CUSTOMER INFORMATION -->

                        <div class="card bg-light border-0 mb-4">

                            <div class="card-body">

                                <h6 class="fw-bold mb-3">

                                    <i class="bi bi-person me-2"></i>

                                    Customer Information

                                </h6>


                                <div class="row">

                                    <div class="col-md-6 mb-2">

                                        <strong>Name:</strong>

                                        <?php
                                        echo htmlspecialchars(
                                            $order["customer_name"]
                                        );
                                        ?>

                                    </div>


                                    <div class="col-md-6 mb-2">

                                        <strong>Email:</strong>

                                        <?php
                                        echo htmlspecialchars(
                                            $order["customer_email"]
                                        );
                                        ?>

                                    </div>


                                    <div class="col-md-6 mb-2">

                                        <strong>Phone:</strong>

                                        <?php
                                        echo htmlspecialchars(
                                            $order["customer_phone"]
                                        );
                                        ?>

                                    </div>


                                    <div class="col-md-6 mb-2">

                                        <strong>User ID:</strong>

                                        <?php
                                        echo (int) $order["user_id"];
                                        ?>

                                    </div>

                                </div>

                            </div>

                        </div>


                        <!-- DELIVERY ADDRESS -->

                        <div class="card bg-light border-0 mb-4">

                            <div class="card-body">

                                <h6 class="fw-bold mb-3">

                                    <i class="bi bi-geo-alt me-2"></i>

                                    Delivery Address

                                </h6>


                                <p class="mb-1">

                                    <?php
                                    echo nl2br(
                                        htmlspecialchars(
                                            $order["address"]
                                        )
                                    );
                                    ?>

                                </p>


                                <p class="mb-0">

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

                        </div>


                        <!-- ORDER ITEMS -->

                        <h6 class="fw-bold mb-3">

                            <i class="bi bi-box-seam me-2"></i>

                            Order Items

                        </h6>


                        <div class="table-responsive">

                            <table class="table table-bordered align-middle">

                                <thead class="table-light">

                                    <tr>

                                        <th>
                                            Product
                                        </th>

                                        <th class="text-center">
                                            Quantity
                                        </th>

                                        <th class="text-end">
                                            Price
                                        </th>

                                        <th class="text-end">
                                            Subtotal
                                        </th>

                                    </tr>

                                </thead>


                                <tbody>

                                <?php

                                $items =
                                    $orderItems[$order["id"]]
                                    ?? [];

                                ?>


                                <?php if (empty($items)): ?>

                                    <tr>

                                        <td
                                            colspan="4"
                                            class="text-center text-muted"
                                        >

                                            No items found.

                                        </td>

                                    </tr>

                                <?php else: ?>

                                    <?php foreach ($items as $item): ?>

                                        <tr>

                                            <!-- PRODUCT -->

                                            <td>

                                                <?php
                                                echo htmlspecialchars(
                                                    $item["product_name"]
                                                    ?? "Product"
                                                );
                                                ?>

                                            </td>


                                            <!-- QUANTITY -->

                                            <td class="text-center">

                                                <?php
                                                echo (int) $item["quantity"];
                                                ?>

                                            </td>


                                            <!-- PRICE -->

                                            <td class="text-end">

                                                ₹<?php
                                                echo number_format(
                                                    $item["price"],
                                                    2
                                                );
                                                ?>

                                            </td>


                                            <!-- SUBTOTAL -->

                                            <td class="text-end">

                                                ₹<?php
                                                echo number_format(
                                                    $item["price"] *
                                                    $item["quantity"],
                                                    2
                                                );
                                                ?>

                                            </td>

                                        </tr>

                                    <?php endforeach; ?>

                                <?php endif; ?>

                                </tbody>

                            </table>

                        </div>


                        <!-- ORDER SUMMARY -->

                        <div class="row justify-content-end">

                            <div class="col-md-6">

                                <div class="d-flex justify-content-between mb-2">

                                    <span>
                                        Order Total
                                    </span>

                                    <strong>

                                        ₹<?php
                                        echo number_format(
                                            $order["total_amount"],
                                            2
                                        );
                                        ?>

                                    </strong>

                                </div>


                                <div class="d-flex justify-content-between">

                                    <span>
                                        Payment
                                    </span>

                                    <strong>

                                        <?php
                                        echo htmlspecialchars(
                                            $order["payment_method"]
                                        );
                                        ?>

                                    </strong>

                                </div>

                            </div>

                        </div>


                        <?php if (
                            $order["status"] !== "Cancelled" &&
                            $order["status"] !== "Delivered"
                        ): ?>

                            <hr>


                            <!-- UPDATE STATUS -->

                            <form
                                method="POST"
                                action="orders.php"
                            >

                                <input
                                    type="hidden"
                                    name="order_id"
                                    value="<?php echo (int) $order["id"]; ?>"
                                >


                                <div class="row align-items-end">

                                    <div class="col-md-8">

                                        <label class="form-label fw-semibold">

                                            Update Order Status

                                        </label>


                                        <select
                                            name="status"
                                            class="form-select"
                                            required
                                        >

                                            <?php

                                            $statuses = [
                                                "Pending",
                                                "Processing",
                                                "Shipped",
                                                "Delivered"
                                            ];

                                            foreach ($statuses as $status):

                                            ?>

                                                <option
                                                    value="<?php echo $status; ?>"
                                                    <?php
                                                    echo $order["status"] === $status
                                                        ? "selected"
                                                        : "";
                                                    ?>
                                                >

                                                    <?php echo $status; ?>

                                                </option>

                                            <?php endforeach; ?>

                                        </select>

                                    </div>


                                    <div class="col-md-4 mt-3 mt-md-0">

                                        <button
                                            type="submit"
                                            name="update_status"
                                            value="1"
                                            class="btn btn-success w-100"
                                        >

                                            <i class="bi bi-check-circle me-1"></i>

                                            Update Status

                                        </button>

                                    </div>

                                </div>

                            </form>

                        <?php else: ?>

                            <hr>

                            <div class="alert alert-secondary mb-0">

                                <i class="bi bi-info-circle me-2"></i>

                                <?php if ($order["status"] === "Cancelled"): ?>

                                    This order was cancelled and its status cannot be changed.

                                <?php else: ?>

                                    This order has been delivered and its status cannot be changed.

                                <?php endif; ?>

                            </div>

                        <?php endif; ?>


                    </div>


                    <!-- MODAL FOOTER -->

                    <div class="modal-footer">

                        <button
                            type="button"
                            class="btn btn-secondary"
                            data-bs-dismiss="modal"
                        >

                            <i class="bi bi-x-circle me-1"></i>

                            Close

                        </button>

                    </div>

                </div>

            </div>

        </div>

    <?php endforeach; ?>


</div>


<?php

/* =====================================================
   ADMIN FOOTER
===================================================== */

require_once "includes/admin_footer.php";

?>