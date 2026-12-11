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


/* =====================================================
   SALES ANALYTICS
===================================================== */

$currentMonth = new DateTimeImmutable("first day of this month 00:00:00");
$nextMonth = $currentMonth->modify("+1 month");
$yearStart = new DateTimeImmutable("first day of January " . date("Y") . " 00:00:00");
$chartStart = $currentMonth->modify("-11 months");

$stmt = $conn->prepare("
    SELECT
        COALESCE(SUM(
            CASE
                WHEN created_at >= :month_start
                AND created_at < :next_month
                THEN total_amount ELSE 0
            END
        ), 0) AS month_sales,
        SUM(
            CASE
                WHEN created_at >= :month_start_count
                AND created_at < :next_month_count
                THEN 1 ELSE 0
            END
        ) AS month_orders,
        COALESCE(SUM(
            CASE
                WHEN created_at >= :year_start
                AND created_at < :next_month_year
                THEN total_amount ELSE 0
            END
        ), 0) AS year_sales
    FROM orders
    WHERE status != 'Cancelled'
");

$stmt->execute([
    ":month_start" => $currentMonth->format("Y-m-d H:i:s"),
    ":next_month" => $nextMonth->format("Y-m-d H:i:s"),
    ":month_start_count" => $currentMonth->format("Y-m-d H:i:s"),
    ":next_month_count" => $nextMonth->format("Y-m-d H:i:s"),
    ":year_start" => $yearStart->format("Y-m-d H:i:s"),
    ":next_month_year" => $nextMonth->format("Y-m-d H:i:s")
]);

$salesSummary = $stmt->fetch(PDO::FETCH_ASSOC);
$monthSales = (float) $salesSummary["month_sales"];
$monthOrders = (int) $salesSummary["month_orders"];
$yearSales = (float) $salesSummary["year_sales"];
$averageOrderValue = $monthOrders > 0
    ? $monthSales / $monthOrders
    : 0;


/* Monthly revenue for the latest 12 months, excluding cancelled orders. */

$stmt = $conn->prepare("
    SELECT
        DATE_FORMAT(created_at, '%Y-%m') AS sales_month,
        SUM(total_amount) AS month_total
    FROM orders
    WHERE status != 'Cancelled'
    AND created_at >= :chart_start
    AND created_at < :chart_end
    GROUP BY DATE_FORMAT(created_at, '%Y-%m')
    ORDER BY sales_month
");

$stmt->execute([
    ":chart_start" => $chartStart->format("Y-m-d H:i:s"),
    ":chart_end" => $nextMonth->format("Y-m-d H:i:s")
]);

$monthlySalesResults = $stmt->fetchAll(PDO::FETCH_ASSOC);
$monthlySalesByMonth = [];

foreach ($monthlySalesResults as $monthlySale) {
    $monthlySalesByMonth[$monthlySale["sales_month"]] =
        (float) $monthlySale["month_total"];
}

$salesChartLabels = [];
$salesChartValues = [];

for ($month = $chartStart; $month < $nextMonth; $month = $month->modify("+1 month")) {
    $monthKey = $month->format("Y-m");
    $salesChartLabels[] = $month->format("M Y");
    $salesChartValues[] = $monthlySalesByMonth[$monthKey] ?? 0;
}


/* Order status breakdown for operations context. */

$stmt = $conn->prepare("
    SELECT status, COUNT(*) AS order_count
    FROM orders
    GROUP BY status
    ORDER BY FIELD(status, 'Pending', 'Processing', 'Shipped', 'Delivered', 'Cancelled')
");

$stmt->execute();
$orderStatusResults = $stmt->fetchAll(PDO::FETCH_ASSOC);
$orderStatusLabels = [];
$orderStatusValues = [];
$orderStatusColors = [
    "Pending" => "#ffc107",
    "Processing" => "#0dcaf0",
    "Shipped" => "#0d6efd",
    "Delivered" => "#198754",
    "Cancelled" => "#dc3545"
];
$orderStatusChartColors = [];

foreach ($orderStatusResults as $orderStatus) {
    $orderStatusLabels[] = $orderStatus["status"];
    $orderStatusValues[] = (int) $orderStatus["order_count"];
    $orderStatusChartColors[] =
        $orderStatusColors[$orderStatus["status"]] ?? "#6c757d";
}


/* Best-selling products by quantity from non-cancelled orders. */

$stmt = $conn->prepare("
    SELECT
        order_items.product_name,
        SUM(order_items.quantity) AS quantity_sold,
        SUM(order_items.subtotal) AS product_sales
    FROM order_items
    INNER JOIN orders
        ON order_items.order_id = orders.id
    WHERE orders.status != 'Cancelled'
    GROUP BY order_items.product_name
    ORDER BY quantity_sold DESC, product_sales DESC
    LIMIT 5
");

$stmt->execute();
$topProducts = $stmt->fetchAll(PDO::FETCH_ASSOC);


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

        .analytics-card {
            border: none;
            border-radius: 15px;
        }

        .analytics-chart {
            position: relative;
            min-height: 280px;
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

                Review store performance and manage your ExotiVeg e-commerce platform.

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
         SALES ANALYTICS
    ================================================== -->

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-3">

        <div>

            <h4 class="fw-bold mb-1">

                <i class="bi bi-graph-up-arrow me-2 text-success"></i>

                Sales Analytics

            </h4>

            <p class="text-muted mb-0">

                Revenue excludes cancelled orders. Trends cover the latest 12 months.

            </p>

        </div>

        <span class="text-muted small mt-2 mt-md-0">

            Updated <?php echo date("d M Y, h:i A"); ?>

        </span>

    </div>


    <div class="row g-4 mb-4">

        <div class="col-md-6 col-xl-3">

            <div class="card analytics-card shadow-sm h-100">

                <div class="card-body d-flex justify-content-between align-items-center">

                    <div>

                        <p class="text-muted mb-1">Revenue This Month</p>

                        <h3 class="fw-bold text-success mb-0">

                            ₹<?php echo number_format($monthSales, 2); ?>

                        </h3>

                    </div>

                    <div class="stat-icon bg-success-subtle text-success">

                        <i class="bi bi-currency-rupee"></i>

                    </div>

                </div>

            </div>

        </div>

        <div class="col-md-6 col-xl-3">

            <div class="card analytics-card shadow-sm h-100">

                <div class="card-body d-flex justify-content-between align-items-center">

                    <div>

                        <p class="text-muted mb-1">Orders This Month</p>

                        <h3 class="fw-bold mb-0"><?php echo $monthOrders; ?></h3>

                    </div>

                    <div class="stat-icon bg-primary-subtle text-primary">

                        <i class="bi bi-bag-check"></i>

                    </div>

                </div>

            </div>

        </div>

        <div class="col-md-6 col-xl-3">

            <div class="card analytics-card shadow-sm h-100">

                <div class="card-body d-flex justify-content-between align-items-center">

                    <div>

                        <p class="text-muted mb-1">Average Order Value This Month</p>

                        <h3 class="fw-bold mb-0">₹<?php echo number_format($averageOrderValue, 2); ?></h3>

                    </div>

                    <div class="stat-icon bg-warning-subtle text-warning">

                        <i class="bi bi-receipt"></i>

                    </div>

                </div>

            </div>

        </div>

        <div class="col-md-6 col-xl-3">

            <div class="card analytics-card shadow-sm h-100">

                <div class="card-body d-flex justify-content-between align-items-center">

                    <div>

                        <p class="text-muted mb-1">Revenue This Year</p>

                        <h3 class="fw-bold mb-0">₹<?php echo number_format($yearSales, 2); ?></h3>

                    </div>

                    <div class="stat-icon bg-info-subtle text-info">

                        <i class="bi bi-calendar2-check"></i>

                    </div>

                </div>

            </div>

        </div>

    </div>


    <div class="row g-4 mb-5">

        <div class="col-lg-8">

            <div class="card analytics-card shadow-sm h-100">

                <div class="card-header bg-white border-0 pt-4 px-4">

                    <h5 class="fw-bold mb-0">Monthly Revenue</h5>

                    <small class="text-muted">₹ revenue per month</small>

                </div>

                <div class="card-body px-4">

                    <div class="analytics-chart">

                        <canvas id="monthlySalesChart" aria-label="Monthly revenue over the last 12 months" role="img"></canvas>

                    </div>

                </div>

            </div>

        </div>

        <div class="col-lg-4">

            <div class="card analytics-card shadow-sm h-100">

                <div class="card-header bg-white border-0 pt-4 px-4">

                    <h5 class="fw-bold mb-0">Order Status</h5>

                    <small class="text-muted">All orders by current status</small>

                </div>

                <div class="card-body px-4">

                    <div class="analytics-chart">

                        <canvas id="orderStatusChart" aria-label="Order counts by status" role="img"></canvas>

                    </div>

                </div>

            </div>

        </div>

        <div class="col-12">

            <div class="card analytics-card shadow-sm">

                <div class="card-header bg-white border-0 pt-4 px-4">

                    <div class="d-flex justify-content-between align-items-center">

                        <div>

                            <h5 class="fw-bold mb-1">Top-Selling Products</h5>

                            <small class="text-muted">Ranked by quantity sold, excluding cancelled orders</small>

                        </div>

                        <a href="orders.php" class="btn btn-outline-success btn-sm">View Orders</a>

                    </div>

                </div>

                <div class="card-body px-4">

                    <div class="table-responsive">

                        <table class="table table-hover align-middle mb-0">

                            <thead>

                                <tr>
                                    <th>Rank</th>
                                    <th>Product</th>
                                    <th class="text-end">Quantity Sold</th>
                                    <th class="text-end">Sales</th>
                                </tr>

                            </thead>

                            <tbody>

                                <?php if (count($topProducts) > 0): ?>

                                    <?php foreach ($topProducts as $index => $product): ?>

                                        <tr>
                                            <td><span class="badge bg-success-subtle text-success">#<?php echo $index + 1; ?></span></td>
                                            <td class="fw-semibold"><?php echo htmlspecialchars($product["product_name"]); ?></td>
                                            <td class="text-end"><?php echo number_format((float) $product["quantity_sold"], 2); ?></td>
                                            <td class="text-end fw-semibold">₹<?php echo number_format((float) $product["product_sales"], 2); ?></td>
                                        </tr>

                                    <?php endforeach; ?>

                                <?php else: ?>

                                    <tr>
                                        <td colspan="4" class="text-center text-muted py-4">No product sales to display yet.</td>
                                    </tr>

                                <?php endif; ?>

                            </tbody>

                        </table>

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

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>

<script>
    const salesChartLabels = <?php echo json_encode($salesChartLabels, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT); ?>;
    const salesChartValues = <?php echo json_encode($salesChartValues, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT); ?>;
    const orderStatusLabels = <?php echo json_encode($orderStatusLabels, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT); ?>;
    const orderStatusValues = <?php echo json_encode($orderStatusValues, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT); ?>;
    const orderStatusColors = <?php echo json_encode($orderStatusChartColors, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT); ?>;

    new Chart(document.getElementById("monthlySalesChart"), {
        type: "line",
        data: {
            labels: salesChartLabels,
            datasets: [{
                label: "Revenue",
                data: salesChartValues,
                borderColor: "#198754",
                backgroundColor: "rgba(25, 135, 84, 0.12)",
                fill: true,
                tension: 0.35,
                pointRadius: 3,
                pointHoverRadius: 5
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: { intersect: false, mode: "index" },
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: function (context) {
                            return " ₹" + Number(context.parsed.y).toLocaleString("en-IN", {
                                minimumFractionDigits: 2,
                                maximumFractionDigits: 2
                            });
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function (value) {
                            return "₹" + Number(value).toLocaleString("en-IN");
                        }
                    }
                }
            }
        }
    });

    new Chart(document.getElementById("orderStatusChart"), {
        type: "doughnut",
        data: {
            labels: orderStatusLabels,
            datasets: [{
                data: orderStatusValues,
                backgroundColor: orderStatusColors,
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: "bottom",
                    labels: { usePointStyle: true, padding: 16 }
                }
            }
        }
    });
</script>


</body>

</html>