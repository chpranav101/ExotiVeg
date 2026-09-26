<?php

session_start();

require_once "includes/db.php";


/* =====================================================
   LOGIN CHECK
===================================================== */

if (!isset($_SESSION["user_id"])) {

    header("Location: login.php");

    exit;
}


$userId = (int) $_SESSION["user_id"];


/* =====================================================
   USER-SPECIFIC CART INITIALIZATION
===================================================== */

if (!isset($_SESSION["carts"])) {

    $_SESSION["carts"] = [];
}


if (!isset($_SESSION["carts"][$userId])) {

    $_SESSION["carts"][$userId] = [];
}


$cart = &$_SESSION["carts"][$userId];


/* =====================================================
   ADD PRODUCT
===================================================== */

if (isset($_GET["add"])) {

    $productId = (int) $_GET["add"];


    $stmt = $conn->prepare("
        SELECT id, stock_quantity
        FROM products
        WHERE id = :id
        AND status = 'active'
    ");

    $stmt->execute([
        ":id" => $productId
    ]);

    $product = $stmt->fetch(PDO::FETCH_ASSOC);


    if ($product) {

        $stock = (float) $product["stock_quantity"];


        if ($stock > 0) {

            if (!isset($cart[$productId])) {

                $cart[$productId] = 1;

            } else {

                if ($cart[$productId] < $stock) {

                    $cart[$productId]++;

                }

            }

        }

    }


    header("Location: cart.php");

    exit;
}


/* =====================================================
   INCREASE QUANTITY
===================================================== */

if (isset($_GET["increase"])) {

    $productId = (int) $_GET["increase"];


    if (isset($cart[$productId])) {

        $stmt = $conn->prepare("
            SELECT stock_quantity
            FROM products
            WHERE id = :id
            AND status = 'active'
        ");

        $stmt->execute([
            ":id" => $productId
        ]);

        $product = $stmt->fetch(PDO::FETCH_ASSOC);


        if ($product) {

            $stock = (float) $product["stock_quantity"];


            if ($cart[$productId] < $stock) {

                $cart[$productId]++;

            }

        }

    }


    header("Location: cart.php");

    exit;
}


/* =====================================================
   DECREASE QUANTITY
===================================================== */

if (isset($_GET["decrease"])) {

    $productId = (int) $_GET["decrease"];


    if (isset($cart[$productId])) {

        $cart[$productId]--;


        if ($cart[$productId] <= 0) {

            unset($cart[$productId]);

        }

    }


    header("Location: cart.php");

    exit;
}


/* =====================================================
   REMOVE PRODUCT
===================================================== */

if (isset($_GET["remove"])) {

    $productId = (int) $_GET["remove"];


    if (isset($cart[$productId])) {

        unset($cart[$productId]);

    }


    header("Location: cart.php");

    exit;
}


/* =====================================================
   CLEAR CART
===================================================== */

if (isset($_GET["clear"])) {

    $cart = [];


    header("Location: cart.php");

    exit;
}


/* =====================================================
   FETCH CART PRODUCTS
===================================================== */

$cartProducts = [];


if (!empty($cart)) {

    $productIds = array_keys($cart);

    $placeholders = implode(
        ",",
        array_fill(
            0,
            count($productIds),
            "?"
        )
    );


    $sql = "
        SELECT
            products.*,
            categories.name AS category_name
        FROM products

        INNER JOIN categories
            ON products.category_id = categories.id

        WHERE products.id IN ($placeholders)

        AND products.status = 'active'
    ";


    $stmt = $conn->prepare($sql);

    $stmt->execute($productIds);

    $cartProducts = $stmt->fetchAll(PDO::FETCH_ASSOC);
}


/* =====================================================
   CALCULATE TOTALS
===================================================== */

$subtotal = 0;

$totalItems = 0;


foreach ($cartProducts as &$product) {

    $productId = (int) $product["id"];


    /* Make sure quantity exists */

    if (!isset($cart[$productId])) {

        $cart[$productId] = 1;

    }


    /* Make sure quantity is valid */

    $stock = (float) $product["stock_quantity"];


    if ($stock <= 0) {

        unset($cart[$productId]);

        continue;
    }


    if ($cart[$productId] > $stock) {

        $cart[$productId] = (int) $stock;

    }


    if ($cart[$productId] <= 0) {

        unset($cart[$productId]);

        continue;
    }


    $quantity = (int) $cart[$productId];

    $price = (float) $product["price"];


    $productSubtotal = $price * $quantity;


    $product["quantity"] = $quantity;

    $product["subtotal"] = $productSubtotal;


    $subtotal += $productSubtotal;

    $totalItems += $quantity;
}

unset($product);


/* =====================================================
   DELIVERY
===================================================== */

$deliveryCharge = 0;


/*
 * Free delivery for all orders in this project.
 */

$deliveryCharge = 0;


$totalAmount = $subtotal + $deliveryCharge;


$pageTitle = "Shopping Cart | ExotiVeg";

$currentPage = "cart";


require_once "includes/header.php";

?>


<!-- =====================================================
     CART HEADER
===================================================== -->

<section class="bg-light py-5">

    <div class="container">

        <div class="row">

            <div class="col-lg-8">

                <h1 class="fw-bold text-success">

                    <i class="bi bi-cart3 me-2"></i>

                    Shopping Cart

                </h1>

                <p class="text-muted mb-0">

                    Review your selected exotic vegetables.

                </p>

            </div>

        </div>

    </div>

</section>


<!-- =====================================================
     CART CONTENT
===================================================== -->

<section class="py-5">

    <div class="container">


        <?php if (empty($cartProducts)): ?>


            <!-- EMPTY CART -->

            <div class="text-center py-5">

                <i
                    class="bi bi-cart-x text-muted"
                    style="font-size: 80px;"
                ></i>


                <h2 class="mt-4">

                    Your Cart is Empty

                </h2>


                <p class="text-muted">

                    Add some fresh exotic vegetables to your cart.

                </p>


                <a
                    href="products.php"
                    class="btn btn-success"
                >

                    <i class="bi bi-shop me-2"></i>

                    Continue Shopping

                </a>

            </div>


        <?php else: ?>


            <div class="row g-4">


                <!-- =================================================
                     CART ITEMS
                ================================================= -->

                <div class="col-lg-8">


                    <div class="card shadow-sm border-0">

                        <div class="card-body p-0">


                            <?php foreach ($cartProducts as $product): ?>


                                <div class="p-4 border-bottom">


                                    <div class="row align-items-center g-3">


                                        <!-- IMAGE -->

                                        <div class="col-md-2">


                                            <?php if (!empty($product["image"])): ?>


                                                <img
                                                    src="images/<?php echo htmlspecialchars($product["image"]); ?>"
                                                    alt="<?php echo htmlspecialchars($product["name"]); ?>"
                                                    class="img-fluid rounded"
                                                    style="width:100px;height:100px;object-fit:cover;"
                                                >


                                            <?php else: ?>


                                                <div
                                                    class="bg-light rounded d-flex align-items-center justify-content-center"
                                                    style="width:100px;height:100px;"
                                                >

                                                    <i
                                                        class="bi bi-image text-success fs-2"
                                                    ></i>

                                                </div>


                                            <?php endif; ?>


                                        </div>


                                        <!-- PRODUCT INFO -->

                                        <div class="col-md-4">


                                            <h5 class="mb-1">

                                                <?php
                                                echo htmlspecialchars(
                                                    $product["name"]
                                                );
                                                ?>

                                            </h5>


                                            <small class="text-muted">

                                                <?php
                                                echo htmlspecialchars(
                                                    $product["category_name"]
                                                );
                                                ?>

                                            </small>


                                            <div class="mt-2">

                                                <strong class="text-success">

                                                    ₹<?php
                                                    echo number_format(
                                                        $product["price"],
                                                        2
                                                    );
                                                    ?>

                                                </strong>

                                                <small class="text-muted">

                                                    /
                                                    <?php
                                                    echo htmlspecialchars(
                                                        $product["unit"]
                                                    );
                                                    ?>

                                                </small>

                                            </div>

                                        </div>


                                        <!-- QUANTITY -->

                                        <div class="col-md-3">


                                            <div class="d-flex align-items-center justify-content-center">


                                                <a
                                                    href="cart.php?decrease=<?php echo $product["id"]; ?>"
                                                    class="btn btn-outline-secondary btn-sm"
                                                >

                                                    <i class="bi bi-dash"></i>

                                                </a>


                                                <span
                                                    class="mx-3 fw-bold"
                                                >

                                                    <?php
                                                    echo $product["quantity"];
                                                    ?>

                                                </span>


                                                <a
                                                    href="cart.php?increase=<?php echo $product["id"]; ?>"
                                                    class="btn btn-outline-secondary btn-sm"
                                                >

                                                    <i class="bi bi-plus"></i>

                                                </a>

                                            </div>


                                            <div class="text-center mt-2">

                                                <small class="text-muted">

                                                    Stock:
                                                    <?php
                                                    echo number_format(
                                                        $product["stock_quantity"],
                                                        0
                                                    );
                                                    ?>

                                                </small>

                                            </div>

                                        </div>


                                        <!-- SUBTOTAL -->

                                        <div class="col-md-2 text-md-end">


                                            <strong>

                                                ₹<?php
                                                echo number_format(
                                                    $product["subtotal"],
                                                    2
                                                );
                                                ?>

                                            </strong>


                                        </div>


                                        <!-- REMOVE -->

                                        <div class="col-md-1 text-end">


                                            <a
                                                href="cart.php?remove=<?php echo $product["id"]; ?>"
                                                class="btn btn-outline-danger btn-sm"
                                                title="Remove"
                                            >

                                                <i class="bi bi-trash"></i>

                                            </a>

                                        </div>

                                    </div>

                                </div>


                            <?php endforeach; ?>


                            <!-- CLEAR CART -->

                            <div class="p-3 text-end">

                                <a
                                    href="cart.php?clear=1"
                                    class="btn btn-outline-danger btn-sm"
                                    onclick="return confirm('Are you sure you want to clear your cart?');"
                                >

                                    <i class="bi bi-trash me-1"></i>

                                    Clear Cart

                                </a>

                            </div>


                        </div>

                    </div>

                </div>


                <!-- =================================================
                     ORDER SUMMARY
                ================================================= -->

                <div class="col-lg-4">


                    <div class="card shadow-sm border-0">


                        <div class="card-body">


                            <h4 class="fw-bold mb-4">

                                Order Summary

                            </h4>


                            <div class="d-flex justify-content-between mb-3">

                                <span>

                                    Items

                                </span>

                                <strong>

                                    <?php echo $totalItems; ?>

                                </strong>

                            </div>


                            <div class="d-flex justify-content-between mb-3">

                                <span>

                                    Subtotal

                                </span>

                                <strong>

                                    ₹<?php
                                    echo number_format(
                                        $subtotal,
                                        2
                                    );
                                    ?>

                                </strong>

                            </div>


                            <div class="d-flex justify-content-between mb-3">

                                <span>

                                    Delivery

                                </span>

                                <strong class="text-success">

                                    Free

                                </strong>

                            </div>


                            <hr>


                            <div class="d-flex justify-content-between mb-4">

                                <strong class="fs-5">

                                    Total

                                </strong>

                                <strong class="fs-5 text-success">

                                    ₹<?php
                                    echo number_format(
                                        $totalAmount,
                                        2
                                    );
                                    ?>

                                </strong>

                            </div>


                            <a
                                href="checkout.php"
                                class="btn btn-success btn-lg w-100"
                            >

                                <i class="bi bi-credit-card me-2"></i>

                                Proceed to Checkout

                            </a>


                            <a
                                href="products.php"
                                class="btn btn-outline-success w-100 mt-2"
                            >

                                <i class="bi bi-arrow-left me-2"></i>

                                Continue Shopping

                            </a>


                        </div>

                    </div>

                </div>


            </div>


        <?php endif; ?>


    </div>

</section>


<?php

require_once "includes/footer.php";

?>