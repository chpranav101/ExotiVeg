<?php

session_start();

require_once "includes/db.php";

$pageTitle = "Checkout | ExotiVeg";
$currentPage = "checkout";


/*
|--------------------------------------------------------------------------
| Check Login
|--------------------------------------------------------------------------
*/

if (!isset($_SESSION["user_id"])) {

    header("Location: login.php");
    exit;
}


$userId = (int) $_SESSION["user_id"];


/*
|--------------------------------------------------------------------------
| Initialize User-Specific Carts
|--------------------------------------------------------------------------
*/

if (!isset($_SESSION["carts"])) {

    $_SESSION["carts"] = [];
}


if (!isset($_SESSION["carts"][$userId])) {

    $_SESSION["carts"][$userId] = [];
}


/*
|--------------------------------------------------------------------------
| Get Current User's Cart
|--------------------------------------------------------------------------
*/

$cart = &$_SESSION["carts"][$userId];


/*
|--------------------------------------------------------------------------
| Check Cart
|--------------------------------------------------------------------------
*/

if (empty($cart)) {

    header("Location: cart.php");
    exit;
}


/*
|--------------------------------------------------------------------------
| Fetch User Details
|--------------------------------------------------------------------------
*/

$stmt = $conn->prepare("
    SELECT id, name, email, phone
    FROM users
    WHERE id = :id
    LIMIT 1
");

$stmt->execute([
    ":id" => $userId
]);

$user = $stmt->fetch(PDO::FETCH_ASSOC);


if (!$user) {

    unset($_SESSION["user_id"]);
    unset($_SESSION["user_name"]);
    unset($_SESSION["user_email"]);
    unset($_SESSION["user_phone"]);
    unset($_SESSION["user_role"]);

    header("Location: login.php");
    exit;
}


/*
|--------------------------------------------------------------------------
| Fetch Cart Products
|--------------------------------------------------------------------------
*/

$productIds = array_keys($cart);


$placeholders = implode(
    ",",
    array_fill(0, count($productIds), "?")
);


$sql = "
    SELECT
        id,
        name,
        price,
        unit,
        stock_quantity,
        image
    FROM products
    WHERE id IN ($placeholders)
    AND status = 'active'
";


$stmt = $conn->prepare($sql);

$stmt->execute($productIds);

$products = $stmt->fetchAll(PDO::FETCH_ASSOC);


/*
|--------------------------------------------------------------------------
| Calculate Cart Total
|--------------------------------------------------------------------------
*/

$cartItems = [];

$totalAmount = 0;


foreach ($products as $product) {

    $productId = $product["id"];


    /*
    |--------------------------------------------------------------------------
    | Make sure product exists in current user's cart
    |--------------------------------------------------------------------------
    */

    if (!isset($cart[$productId])) {
        continue;
    }


    $quantity = (float) $cart[$productId];


    /*
    |--------------------------------------------------------------------------
    | Make sure quantity does not exceed available stock
    |--------------------------------------------------------------------------
    */

    if ($quantity > (float) $product["stock_quantity"]) {

        $quantity = (float) $product["stock_quantity"];

        $cart[$productId] = $quantity;
    }


    if ($quantity <= 0) {

        unset($cart[$productId]);

        continue;
    }


    $subtotal = $quantity * (float) $product["price"];


    $product["cart_quantity"] = $quantity;
    $product["subtotal"] = $subtotal;


    $cartItems[] = $product;

    $totalAmount += $subtotal;
}


/*
|--------------------------------------------------------------------------
| Remove Products That Are No Longer Available
|--------------------------------------------------------------------------
*/

$validProductIds = [];

foreach ($cartItems as $item) {

    $validProductIds[] = (int) $item["id"];
}


foreach (array_keys($cart) as $cartProductId) {

    if (!in_array((int) $cartProductId, $validProductIds, true)) {

        unset($cart[$cartProductId]);
    }
}


/*
|--------------------------------------------------------------------------
| If Cart Became Empty
|--------------------------------------------------------------------------
*/

if (empty($cartItems)) {

    $cart = [];

    header("Location: cart.php");
    exit;
}


/*
|--------------------------------------------------------------------------
| Delivery Charge
|--------------------------------------------------------------------------
*/

$deliveryCharge = 0;

$grandTotal = $totalAmount + $deliveryCharge;


/*
|--------------------------------------------------------------------------
| Checkout Form
|--------------------------------------------------------------------------
*/

$error = "";


if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $customerName = trim($_POST["customer_name"] ?? "");
    $customerEmail = trim($_POST["customer_email"] ?? "");
    $customerPhone = trim($_POST["customer_phone"] ?? "");

    $address = trim($_POST["address"] ?? "");
    $city = trim($_POST["city"] ?? "");
    $state = trim($_POST["state"] ?? "");
    $pincode = trim($_POST["pincode"] ?? "");

    $paymentMethod = $_POST["payment_method"] ?? "Cash on Delivery";


    /*
    |--------------------------------------------------------------------------
    | Validation
    |--------------------------------------------------------------------------
    */

    if (
        $customerName === "" ||
        $customerEmail === "" ||
        $customerPhone === "" ||
        $address === "" ||
        $city === "" ||
        $state === "" ||
        $pincode === ""
    ) {

        $error = "Please fill in all required fields.";

    } elseif (!filter_var($customerEmail, FILTER_VALIDATE_EMAIL)) {

        $error = "Please enter a valid email address.";

    } elseif (!preg_match("/^[0-9]{10}$/", $customerPhone)) {

        $error = "Please enter a valid 10-digit phone number.";

    } elseif (!preg_match("/^[0-9]{6}$/", $pincode)) {

        $error = "Please enter a valid 6-digit pincode.";

    } elseif ($paymentMethod !== "Cash on Delivery") {

        $error = "Invalid payment method selected.";

    } else {

        try {

            /*
            |--------------------------------------------------------------------------
            | Start Transaction
            |--------------------------------------------------------------------------
            */

            $conn->beginTransaction();


            /*
            |--------------------------------------------------------------------------
            | Re-check Product Stock Before Creating Order
            |--------------------------------------------------------------------------
            */

            foreach ($cartItems as $item) {

                $checkStockStmt = $conn->prepare("
                    SELECT stock_quantity
                    FROM products
                    WHERE id = :id
                    AND status = 'active'
                    FOR UPDATE
                ");

                $checkStockStmt->execute([
                    ":id" => $item["id"]
                ]);

                $currentStock = $checkStockStmt->fetchColumn();


                if (
                    $currentStock === false ||
                    (float) $currentStock < (float) $item["cart_quantity"]
                ) {

                    throw new Exception(
                        "Some products are no longer available in the requested quantity."
                    );
                }
            }


            /*
            |--------------------------------------------------------------------------
            | Insert Order
            |--------------------------------------------------------------------------
            */

            $orderStmt = $conn->prepare("
                INSERT INTO orders
                (
                    user_id,
                    customer_name,
                    customer_email,
                    customer_phone,
                    address,
                    city,
                    state,
                    pincode,
                    total_amount,
                    payment_method,
                    order_status
                )
                VALUES
                (
                    :user_id,
                    :customer_name,
                    :customer_email,
                    :customer_phone,
                    :address,
                    :city,
                    :state,
                    :pincode,
                    :total_amount,
                    :payment_method,
                    'Pending'
                )
            ");


            $orderStmt->execute([
                ":user_id" => $userId,
                ":customer_name" => $customerName,
                ":customer_email" => $customerEmail,
                ":customer_phone" => $customerPhone,
                ":address" => $address,
                ":city" => $city,
                ":state" => $state,
                ":pincode" => $pincode,
                ":total_amount" => $grandTotal,
                ":payment_method" => $paymentMethod
            ]);


            /*
            |--------------------------------------------------------------------------
            | Get New Order ID
            |--------------------------------------------------------------------------
            */

            $orderId = $conn->lastInsertId();


            /*
            |--------------------------------------------------------------------------
            | Insert Order Items
            |--------------------------------------------------------------------------
            */

            $itemStmt = $conn->prepare("
                INSERT INTO order_items
                (
                    order_id,
                    product_id,
                    product_name,
                    quantity,
                    price,
                    subtotal
                )
                VALUES
                (
                    :order_id,
                    :product_id,
                    :product_name,
                    :quantity,
                    :price,
                    :subtotal
                )
            ");


            /*
            |--------------------------------------------------------------------------
            | Update Product Stock
            |--------------------------------------------------------------------------
            */

            $stockStmt = $conn->prepare("
                UPDATE products
                SET stock_quantity = stock_quantity - :quantity
                WHERE id = :id
                AND stock_quantity >= :quantity
            ");


            foreach ($cartItems as $item) {

                /*
                |--------------------------------------------------------------------------
                | Insert Order Item
                |--------------------------------------------------------------------------
                */

                $itemStmt->execute([
                    ":order_id" => $orderId,
                    ":product_id" => $item["id"],
                    ":product_name" => $item["name"],
                    ":quantity" => $item["cart_quantity"],
                    ":price" => $item["price"],
                    ":subtotal" => $item["subtotal"]
                ]);


                /*
                |--------------------------------------------------------------------------
                | Reduce Product Stock
                |--------------------------------------------------------------------------
                */

                $stockStmt->execute([
                    ":quantity" => $item["cart_quantity"],
                    ":id" => $item["id"]
                ]);


                /*
                |--------------------------------------------------------------------------
                | If Stock Update Failed
                |--------------------------------------------------------------------------
                */

                if ($stockStmt->rowCount() === 0) {

                    throw new Exception(
                        "Some products are no longer available in the requested quantity."
                    );
                }
            }


            /*
            |--------------------------------------------------------------------------
            | Commit Transaction
            |--------------------------------------------------------------------------
            */

            $conn->commit();


            /*
            |--------------------------------------------------------------------------
            | Clear ONLY Current User's Cart
            |--------------------------------------------------------------------------
            */

            $_SESSION["carts"][$userId] = [];


            /*
            |--------------------------------------------------------------------------
            | Redirect to Orders
            |--------------------------------------------------------------------------
            */

            header(
                "Location: orders.php?success=1&order_id=" . $orderId
            );

            exit;


        } catch (Exception $e) {

            /*
            |--------------------------------------------------------------------------
            | Rollback if Something Goes Wrong
            |--------------------------------------------------------------------------
            */

            if ($conn->inTransaction()) {

                $conn->rollBack();
            }


            $error = "Unable to place the order. Please try again.";
        }
    }
}


include "includes/header.php";

?>


<div class="container py-5">


    <!-- Page Heading -->

    <div class="text-center mb-5">

        <h1 class="fw-bold">

            <i class="bi bi-credit-card me-2 text-success"></i>

            Checkout

        </h1>

        <p class="text-muted">

            Enter your delivery details and confirm your order.

        </p>

    </div>


    <?php if ($error !== ""): ?>

        <div class="alert alert-danger">

            <i class="bi bi-exclamation-triangle me-2"></i>

            <?php echo htmlspecialchars($error); ?>

        </div>

    <?php endif; ?>


    <form method="POST">

        <div class="row g-4">


            <!-- LEFT SIDE -->

            <div class="col-lg-8">


                <!-- Customer Information -->

                <div class="card shadow-sm border-0 mb-4">

                    <div class="card-header bg-success text-white">

                        <h5 class="mb-0">

                            <i class="bi bi-person me-2"></i>

                            Customer Information

                        </h5>

                    </div>


                    <div class="card-body">

                        <div class="row g-3">


                            <div class="col-md-6">

                                <label class="form-label">

                                    Full Name *

                                </label>

                                <input
                                    type="text"
                                    name="customer_name"
                                    class="form-control"
                                    value="<?php echo htmlspecialchars($user["name"]); ?>"
                                    required
                                >

                            </div>


                            <div class="col-md-6">

                                <label class="form-label">

                                    Email *

                                </label>

                                <input
                                    type="email"
                                    name="customer_email"
                                    class="form-control"
                                    value="<?php echo htmlspecialchars($user["email"]); ?>"
                                    required
                                >

                            </div>


                            <div class="col-md-6">

                                <label class="form-label">

                                    Phone Number *

                                </label>

                                <input
                                    type="text"
                                    name="customer_phone"
                                    class="form-control"
                                    value="<?php echo htmlspecialchars($user["phone"] ?? ""); ?>"
                                    maxlength="10"
                                    required
                                >

                            </div>


                        </div>

                    </div>

                </div>


                <!-- Delivery Address -->

                <div class="card shadow-sm border-0 mb-4">

                    <div class="card-header bg-success text-white">

                        <h5 class="mb-0">

                            <i class="bi bi-geo-alt me-2"></i>

                            Delivery Address

                        </h5>

                    </div>


                    <div class="card-body">

                        <div class="mb-3">

                            <label class="form-label">

                                Address *

                            </label>

                            <textarea
                                name="address"
                                class="form-control"
                                rows="3"
                                placeholder="House/Flat No., Street, Area"
                                required
                            ></textarea>

                        </div>


                        <div class="row g-3">


                            <div class="col-md-4">

                                <label class="form-label">

                                    City *

                                </label>

                                <input
                                    type="text"
                                    name="city"
                                    class="form-control"
                                    placeholder="Pune"
                                    required
                                >

                            </div>


                            <div class="col-md-4">

                                <label class="form-label">

                                    State *

                                </label>

                                <input
                                    type="text"
                                    name="state"
                                    class="form-control"
                                    placeholder="Maharashtra"
                                    required
                                >

                            </div>


                            <div class="col-md-4">

                                <label class="form-label">

                                    Pincode *

                                </label>

                                <input
                                    type="text"
                                    name="pincode"
                                    class="form-control"
                                    maxlength="6"
                                    placeholder="411001"
                                    required
                                >

                            </div>


                        </div>

                    </div>

                </div>


                <!-- Payment -->

                <div class="card shadow-sm border-0">

                    <div class="card-header bg-success text-white">

                        <h5 class="mb-0">

                            <i class="bi bi-wallet2 me-2"></i>

                            Payment Method

                        </h5>

                    </div>


                    <div class="card-body">

                        <div class="form-check">

                            <input
                                class="form-check-input"
                                type="radio"
                                name="payment_method"
                                value="Cash on Delivery"
                                id="cod"
                                checked
                            >

                            <label
                                class="form-check-label"
                                for="cod"
                            >

                                <strong>Cash on Delivery</strong>

                                <br>

                                <small class="text-muted">

                                    Pay when your order is delivered.

                                </small>

                            </label>

                        </div>

                    </div>

                </div>

            </div>


            <!-- RIGHT SIDE -->

            <div class="col-lg-4">


                <div class="card shadow-sm border-0">


                    <div class="card-header bg-success text-white">

                        <h5 class="mb-0">

                            <i class="bi bi-bag-check me-2"></i>

                            Order Summary

                        </h5>

                    </div>


                    <div class="card-body">


                        <?php foreach ($cartItems as $item): ?>

                            <div class="d-flex justify-content-between mb-3">

                                <div>

                                    <strong>

                                        <?php
                                        echo htmlspecialchars(
                                            $item["name"]
                                        );
                                        ?>

                                    </strong>

                                    <br>

                                    <small class="text-muted">

                                        <?php
                                        echo $item["cart_quantity"];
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


                                <span class="fw-bold">

                                    ₹<?php
                                    echo number_format(
                                        $item["subtotal"],
                                        2
                                    );
                                    ?>

                                </span>

                            </div>

                        <?php endforeach; ?>


                        <hr>


                        <div class="d-flex justify-content-between mb-2">

                            <span>

                                Subtotal

                            </span>

                            <strong>

                                ₹<?php
                                echo number_format(
                                    $totalAmount,
                                    2
                                );
                                ?>

                            </strong>

                        </div>


                        <div class="d-flex justify-content-between mb-2">

                            <span>

                                Delivery

                            </span>

                            <strong class="text-success">

                                Free

                            </strong>

                        </div>


                        <hr>


                        <div class="d-flex justify-content-between">

                            <h5 class="fw-bold">

                                Total

                            </h5>


                            <h5 class="fw-bold text-success">

                                ₹<?php
                                echo number_format(
                                    $grandTotal,
                                    2
                                );
                                ?>

                            </h5>

                        </div>


                        <button
                            type="submit"
                            class="btn btn-success btn-lg w-100 mt-4"
                        >

                            <i class="bi bi-check-circle me-2"></i>

                            Place Order

                        </button>


                        <a
                            href="cart.php"
                            class="btn btn-outline-secondary w-100 mt-2"
                        >

                            <i class="bi bi-arrow-left me-2"></i>

                            Back to Cart

                        </a>


                    </div>

                </div>

            </div>

        </div>

    </form>

</div>


<?php include "includes/footer.php"; ?>