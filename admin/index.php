<?php

session_start();

require_once "../includes/db.php";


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
   DASHBOARD STATISTICS
===================================================== */

/* Total Products */

$stmt = $conn->prepare("
    SELECT COUNT(*)
    FROM products
");

$stmt->execute();

$totalProducts = (int) $stmt->fetchColumn();


/* Active Products */

$stmt = $conn->prepare("
    SELECT COUNT(*)
    FROM products
    WHERE status = 'active'
");

$stmt->execute();

$activeProducts = (int) $stmt->fetchColumn();


/* Total Categories */

$stmt = $conn->prepare("
    SELECT COUNT(*)
    FROM categories
");

$stmt->execute();

$totalCategories = (int) $stmt->fetchColumn();


/* Total Customers */

$stmt = $conn->prepare("
    SELECT COUNT(*)
    FROM users
    WHERE role = 'customer'
");

$stmt->execute();

$totalCustomers = (int) $stmt->fetchColumn();


/* Total Orders */

$stmt = $conn->prepare("
    SELECT COUNT(*)
    FROM orders
");

$stmt->execute();

$totalOrders = (int) $stmt->fetchColumn();


/* Total Sales */

$stmt = $conn->prepare("
    SELECT COALESCE(SUM(total_amount), 0)
    FROM orders
    WHERE status != 'Cancelled'
");

$stmt->execute();

$totalSales = (float) $stmt->fetchColumn();


/* Low Stock Products */

$stmt = $conn->prepare("
    SELECT COUNT(*)
    FROM products
    WHERE stock_quantity > 0
    AND stock_quantity <= 5
    AND status = 'active'
");

$stmt->execute();

$lowStockProducts = (int) $stmt->fetchColumn();


/* Out of Stock Products */

$stmt = $conn->prepare("
    SELECT COUNT(*)
    FROM products
    WHERE stock_quantity <= 0
    AND status = 'active'
");

$stmt->execute();

$outOfStockProducts = (int) $stmt->fetchColumn();


/* =====================================================
   RECENT ORDERS
===================================================== */

$stmt = $conn->prepare("
    SELECT
        id,
        customer_name,
        customer_email,
        total_amount,
        status,
        created_at
    FROM orders
    ORDER BY created_at DESC
    LIMIT 5
");

$stmt->execute();

$recentOrders = $stmt->fetchAll(PDO::FETCH_ASSOC);


/* =====================================================
   PAGE TITLE
===================================================== */

$pageTitle = "Admin Dashboard | ExotiVeg";

?>

<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>
        <?php echo htmlspecialchars($pageTitle); ?>
    </title>


    <!-- Bootstrap -->

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >


    <!-- Bootstrap Icons -->

    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
    >


    <style>

        body {
            background-color: #f8f9fa;
        }

        .admin-navbar {
            background: linear-gradient(
                135deg,
                #198754,
                #146c43
            );
        }

        .stat-card {
            border: none;
            border-radius: 15px;
            transition: transform 0.2s ease,
                        box-shadow 0.2s ease;
        }

        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 25px
                rgba(0, 0, 0, 0.10) !important;
        }

        .stat-icon {
            width: 55px;
            height: 55px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            font-size: 25px;
        }

        .management-card {
            border: none;
            border-radius: 15px;
            transition: transform 0.2s ease,
                        box-shadow 0.2s ease;
        }

        .management-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 25px
                rgba(0, 0, 0, 0.10) !important;
        }

        .management-icon {
            font-size: 35px;
        }

        .dashboard-title {
            font-weight: 700;
        }

        .table-card {
            border: none;
            border-radius: 15px;
        }

    </style>

</head>


<body>


<!-- =====================================================
     ADMIN NAVBAR
===================================================== -->

<nav class="navbar navbar-dark admin-navbar shadow-sm">

    <div class="container">


        <a
            href="index.php"
            class="navbar-brand fw-bold"
        >

            <i class="bi bi-shield-lock-fill me-2"></i>

            ExotiVeg Admin

        </a>


        <div class="d-flex align-items-center gap-2">


            <span class="text-white d-none d-md-inline">

                <i class="bi bi-person-circle me-1"></i>

                <?php
                echo htmlspecialchars(
                    $_SESSION["user_name"]
                );
                ?>

            </span>


            <a
                href="../index.php"
                target="_blank"
                class="btn btn-light btn-sm"
            >

                <i class="bi bi-shop me-1"></i>

                Website

            </a>


            <a
                href="../logout.php"
                class="btn btn-danger btn-sm"
            >

                <i class="bi bi-box-arrow-right me-1"></i>

                Logout

            </a>

        </div>

    </div>

</nav>


<!-- =====================================================
     MAIN CONTENT
===================================================== -->

<div class="container py-5">


    <!-- PAGE HEADER -->

    <div class="mb-4">

        <h2 class="dashboard-title mb-1">

            <i class="bi bi-speedometer2 me-2 text-success"></i>

            Admin Dashboard

        </h2>


        <p class="text-muted mb-0">

            Manage your ExotiVeg e-commerce platform from one place.

        </p>

    </div>


    <!-- =================================================
         STATISTICS
    ================================================== -->

    <div class="row g-4 mb-5">


        <!-- TOTAL PRODUCTS -->

        <div class="col-md-6 col-lg-3">

            <div class="card stat-card shadow-sm h-100">

                <div class="card-body">

                    <div class="d-flex justify-content-between align-items-center">


                        <div>

                            <p class="text-muted mb-1">

                                Total Products

                            </p>


                            <h3 class="fw-bold mb-0">

                                <?php
                                echo $totalProducts;
                                ?>

                            </h3>

                        </div>


                        <div class="stat-icon bg-primary-subtle text-primary">

                            <i class="bi bi-box-seam"></i>

                        </div>

                    </div>

                </div>

            </div>

        </div>


        <!-- ACTIVE PRODUCTS -->

        <div class="col-md-6 col-lg-3">

            <div class="card stat-card shadow-sm h-100">

                <div class="card-body">

                    <div class="d-flex justify-content-between align-items-center">


                        <div>

                            <p class="text-muted mb-1">

                                Active Products

                            </p>


                            <h3 class="fw-bold text-success mb-0">

                                <?php
                                echo $activeProducts;
                                ?>

                            </h3>

                        </div>


                        <div class="stat-icon bg-success-subtle text-success">

                            <i class="bi bi-check-circle"></i>

                        </div>

                    </div>

                </div>

            </div>

        </div>


        <!-- CATEGORIES -->

        <div class="col-md-6 col-lg-3">

            <div class="card stat-card shadow-sm h-100">

                <div class="card-body">

                    <div class="d-flex justify-content-between align-items-center">


                        <div>

                            <p class="text-muted mb-1">

                                Categories

                            </p>


                            <h3 class="fw-bold mb-0">

                                <?php
                                echo $totalCategories;
                                ?>

                            </h3>

                        </div>


                        <div class="stat-icon bg-warning-subtle text-warning">

                            <i class="bi bi-grid"></i>

                        </div>

                    </div>

                </div>

            </div>

        </div>


        <!-- CUSTOMERS -->

        <div class="col-md-6 col-lg-3">

            <div class="card stat-card shadow-sm h-100">

                <div class="card-body">

                    <div class="d-flex justify-content-between align-items-center">


                        <div>

                            <p class="text-muted mb-1">

                                Customers

                            </p>


                            <h3 class="fw-bold mb-0">

                                <?php
                                echo $totalCustomers;
                                ?>

                            </h3>

                        </div>


                        <div class="stat-icon bg-info-subtle text-info">

                            <i class="bi bi-people"></i>

                        </div>

                    </div>

                </div>

            </div>

        </div>


        <!-- TOTAL ORDERS -->

        <div class="col-md-6 col-lg-4">

            <div class="card stat-card shadow-sm h-100">

                <div class="card-body">

                    <div class="d-flex justify-content-between align-items-center">


                        <div>

                            <p class="text-muted mb-1">

                                Total Orders

                            </p>


                            <h3 class="fw-bold mb-0">

                                <?php
                                echo $totalOrders;
                                ?>

                            </h3>

                        </div>


                        <div class="stat-icon bg-secondary-subtle text-secondary">

                            <i class="bi bi-cart-check"></i>

                        </div>

                    </div>

                </div>

            </div>

        </div>


        <!-- TOTAL SALES -->

        <div class="col-md-6 col-lg-4">

            <div class="card stat-card shadow-sm h-100">

                <div class="card-body">

                    <div class="d-flex justify-content-between align-items-center">


                        <div>

                            <p class="text-muted mb-1">

                                Total Sales

                            </p>


                            <h3 class="fw-bold text-success mb-0">

                                ₹<?php

                                echo number_format(
                                    $totalSales,
                                    2
                                );

                                ?>

                            </h3>

                        </div>


                        <div class="stat-icon bg-success-subtle text-success">

                            <i class="bi bi-currency-rupee"></i>

                        </div>

                    </div>

                </div>

            </div>

        </div>


        <!-- LOW STOCK -->

        <div class="col-md-6 col-lg-4">

            <div class="card stat-card shadow-sm h-100">

                <div class="card-body">

                    <div class="d-flex justify-content-between align-items-center">


                        <div>

                            <p class="text-muted mb-1">

                                Low Stock

                            </p>


                            <h3 class="fw-bold text-warning mb-0">

                                <?php
                                echo $lowStockProducts;
                                ?>

                            </h3>

                        </div>


                        <div class="stat-icon bg-warning-subtle text-warning">

                            <i class="bi bi-exclamation-triangle"></i>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>


    <!-- =================================================
         STOCK ALERT
    ================================================== -->

    <?php if (
        $lowStockProducts > 0 ||
        $outOfStockProducts > 0
    ): ?>


        <div class="alert alert-warning shadow-sm">

            <div class="d-flex align-items-center">


                <i
                    class="bi bi-exclamation-triangle-fill fs-4 me-3"
                ></i>


                <div>

                    <strong>
                        Inventory Alert
                    </strong>


                    <div>

                        <?php

                        echo $lowStockProducts;

                        ?>

                        product(s) have low stock and

                        <?php

                        echo $outOfStockProducts;

                        ?>

                        product(s) are out of stock.


                        <a
                            href="inventory.php"
                            class="alert-link"
                        >

                            Manage Inventory

                        </a>

                    </div>

                </div>

            </div>

        </div>


    <?php endif; ?>


    <!-- =================================================
         MANAGEMENT SECTION
    ================================================== -->

    <div class="d-flex justify-content-between align-items-center mb-3">

        <h4 class="fw-bold mb-0">

            <i class="bi bi-grid-1x2 me-2 text-success"></i>

            Management

        </h4>

    </div>


    <div class="row g-4 mb-5">


        <!-- PRODUCTS -->

        <div class="col-md-6 col-lg-4">

            <div class="card management-card shadow-sm h-100">

                <div class="card-body text-center p-4">

                    <div class="management-icon text-success mb-3">

                        <i class="bi bi-box-seam"></i>

                    </div>


                    <h5 class="fw-bold">

                        Products

                    </h5>


                    <p class="text-muted">

                        Add and manage your exotic vegetable products.

                    </p>


                    <a
                        href="products.php"
                        class="btn btn-success"
                    >

                        Manage Products

                    </a>

                </div>

            </div>

        </div>


        <!-- CATEGORIES -->

        <div class="col-md-6 col-lg-4">

            <div class="card management-card shadow-sm h-100">

                <div class="card-body text-center p-4">

                    <div class="management-icon text-primary mb-3">

                        <i class="bi bi-grid"></i>

                    </div>


                    <h5 class="fw-bold">

                        Categories

                    </h5>


                    <p class="text-muted">

                        Create and organize product categories.

                    </p>


                    <a
                        href="categories.php"
                        class="btn btn-primary"
                    >

                        Manage Categories

                    </a>

                </div>

            </div>

        </div>


        <!-- ORDERS -->

        <div class="col-md-6 col-lg-4">

            <div class="card management-card shadow-sm h-100">

                <div class="card-body text-center p-4">

                    <div class="management-icon text-warning mb-3">

                        <i class="bi bi-cart-check"></i>

                    </div>


                    <h5 class="fw-bold">

                        Orders

                    </h5>


                    <p class="text-muted">

                        View customer orders and update order status.

                    </p>


                    <a
                        href="orders.php"
                        class="btn btn-warning"
                    >

                        Manage Orders

                    </a>

                </div>

            </div>

        </div>


        <!-- USERS -->

        <div class="col-md-6 col-lg-4">

            <div class="card management-card shadow-sm h-100">

                <div class="card-body text-center p-4">

                    <div class="management-icon text-info mb-3">

                        <i class="bi bi-people"></i>

                    </div>


                    <h5 class="fw-bold">

                        Users

                    </h5>


                    <p class="text-muted">

                        Manage customer and administrator accounts.

                    </p>


                    <a
                        href="users.php"
                        class="btn btn-info text-white"
                    >

                        Manage Users

                    </a>

                </div>

            </div>

        </div>


        <!-- INVENTORY -->

        <div class="col-md-6 col-lg-4">

            <div class="card management-card shadow-sm h-100">

                <div class="card-body text-center p-4">

                    <div class="management-icon text-danger mb-3">

                        <i class="bi bi-boxes"></i>

                    </div>


                    <h5 class="fw-bold">

                        Inventory

                    </h5>


                    <p class="text-muted">

                        Monitor stock levels and update inventory.

                    </p>


                    <a
                        href="inventory.php"
                        class="btn btn-danger"
                    >

                        Manage Inventory

                    </a>

                </div>

            </div>

        </div>


        <!-- WEBSITE -->

        <div class="col-md-6 col-lg-4">

            <div class="card management-card shadow-sm h-100">

                <div class="card-body text-center p-4">

                    <div class="management-icon text-secondary mb-3">

                        <i class="bi bi-globe"></i>

                    </div>


                    <h5 class="fw-bold">

                        View Website

                    </h5>


                    <p class="text-muted">

                        Open the customer-facing ExotiVeg website.

                    </p>


                    <a
                        href="../index.php"
                        target="_blank"
                        class="btn btn-secondary"
                    >

                        Visit Website

                    </a>

                </div>

            </div>

        </div>

    </div>


    <!-- =================================================
         RECENT ORDERS
    ================================================== -->

    <div class="card table-card shadow-sm mb-5">


        <div class="card-header bg-white border-0 pt-4 px-4">

            <div class="d-flex justify-content-between align-items-center">

                <h4 class="fw-bold mb-0">

                    <i class="bi bi-clock-history me-2 text-success"></i>

                    Recent Orders

                </h4>


                <a
                    href="orders.php"
                    class="btn btn-outline-success btn-sm"
                >

                    View All Orders

                </a>

            </div>

        </div>


        <div class="card-body px-4">


            <div class="table-responsive">

                <table class="table table-hover align-middle">


                    <thead>

                        <tr>

                            <th>
                                Order
                            </th>

                            <th>
                                Customer
                            </th>

                            <th>
                                Date
                            </th>

                            <th>
                                Total
                            </th>

                            <th>
                                Status
                            </th>

                        </tr>

                    </thead>


                    <tbody>


                    <?php if (count($recentOrders) > 0): ?>


                        <?php foreach ($recentOrders as $order): ?>


                            <?php

                            switch ($order["status"]) {

                                case "Processing":
                                    $statusClass = "bg-info";
                                    break;

                                case "Shipped":
                                    $statusClass = "bg-primary";
                                    break;

                                case "Delivered":
                                    $statusClass = "bg-success";
                                    break;

                                case "Cancelled":
                                    $statusClass = "bg-danger";
                                    break;

                                default:
                                    $statusClass = "bg-warning text-dark";
                                    break;
                            }

                            ?>


                            <tr>


                                <td>

                                    <strong>

                                        #<?php
                                        echo $order["id"];
                                        ?>

                                    </strong>

                                </td>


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


                                <td>

                                    <?php

                                    echo date(
                                        "d M Y, h:i A",
                                        strtotime(
                                            $order["created_at"]
                                        )
                                    );

                                    ?>

                                </td>


                                <td>

                                    <strong>

                                        ₹<?php

                                        echo number_format(
                                            (float) $order["total_amount"],
                                            2
                                        );

                                        ?>

                                    </strong>

                                </td>


                                <td>

                                    <span
                                        class="badge <?php echo $statusClass; ?>"
                                    >

                                        <?php
                                        echo htmlspecialchars(
                                            $order["status"]
                                        );
                                        ?>

                                    </span>

                                </td>

                            </tr>


                        <?php endforeach; ?>


                    <?php else: ?>


                        <tr>

                            <td
                                colspan="5"
                                class="text-center py-5"
                            >

                                <i
                                    class="bi bi-cart-x fs-1 text-muted"
                                ></i>


                                <p class="text-muted mt-3 mb-0">

                                    No orders have been placed yet.

                                </p>

                            </td>

                        </tr>


                    <?php endif; ?>


                    </tbody>

                </table>

            </div>

        </div>

    </div>


    <!-- =================================================
         FOOTER
    ================================================== -->

    <div class="text-center text-muted py-3">

        <small>

            © <?php echo date("Y"); ?> ExotiVeg —
            Admin Management Panel

        </small>

    </div>


</div>


<!-- =====================================================
     BOOTSTRAP JS
===================================================== -->

<script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
></script>


</body>

</html>