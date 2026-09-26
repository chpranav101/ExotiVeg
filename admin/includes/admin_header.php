<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once dirname(__DIR__, 2) . "/includes/db.php";


/* =====================================================
   ADMIN AUTHENTICATION
===================================================== */

if (
    !isset($_SESSION["user_id"]) ||
    !isset($_SESSION["user_role"]) ||
    $_SESSION["user_role"] !== "admin"
) {
    header("Location: ../../login.php");
    exit;
}


/* =====================================================
   PAGE TITLE
===================================================== */

if (!isset($pageTitle)) {
    $pageTitle = "Admin Panel | ExotiVeg";
}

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


        /* ================================
           ADMIN NAVBAR
        ================================= */

        .admin-navbar {
            background: linear-gradient(
                135deg,
                #198754,
                #146c43
            );
        }


        .admin-navbar .nav-link {
            color: rgba(255, 255, 255, 0.9);
            padding: 8px 10px;
            margin-right: 3px;
            border-radius: 6px;
            white-space: nowrap;
        }


        .admin-navbar .nav-link:hover,
        .admin-navbar .nav-link.active {
            color: #ffffff;
            background-color: rgba(255, 255, 255, 0.12);
        }


        .admin-brand {
            font-weight: 700;
            white-space: nowrap;
        }


        .admin-content {
            min-height: calc(100vh - 70px);
        }


        /* ================================
           ADMIN USER
        ================================= */

        .admin-user {
            color: #ffffff;
            white-space: nowrap;
            margin-left: 12px;
            margin-right: 8px;
            padding-left: 14px;
            border-left: 1px solid rgba(255, 255, 255, 0.35);
        }


        /* ================================
           WEBSITE BUTTON
        ================================= */

        .admin-website-btn {
            white-space: nowrap;
            margin-right: 6px;
        }


        /* ================================
           LOGOUT BUTTON
        ================================= */

        .admin-logout-btn {
            white-space: nowrap;
        }


        /* ================================
           MOBILE
        ================================= */

        @media (max-width: 991.98px) {

            .admin-navbar .navbar-nav {
                margin-top: 10px;
            }


            .admin-navbar .nav-link {
                margin-right: 0;
            }


            .admin-user {
                margin-left: 0;
                margin-top: 12px;
                padding-left: 0;
                padding-top: 10px;
                border-left: none;
                border-top: 1px solid rgba(255, 255, 255, 0.35);
            }


            .admin-website-btn {
                margin-top: 10px;
                margin-right: 6px;
            }


            .admin-logout-btn {
                margin-top: 10px;
            }

        }

    </style>

</head>


<body>


<!-- =====================================================
     ADMIN NAVBAR
===================================================== -->

<nav class="navbar navbar-expand-lg navbar-dark admin-navbar shadow-sm">

    <div class="container">


        <!-- BRAND -->

        <a
            href="index.php"
            class="navbar-brand admin-brand"
        >

            <i class="bi bi-shield-lock-fill me-2"></i>

            ExotiVeg Admin

        </a>


        <!-- MOBILE TOGGLE -->

        <button
            class="navbar-toggler"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#adminNavbar"
            aria-controls="adminNavbar"
            aria-expanded="false"
            aria-label="Toggle navigation"
        >

            <span class="navbar-toggler-icon"></span>

        </button>


        <!-- NAVIGATION -->

        <div
            class="collapse navbar-collapse"
            id="adminNavbar"
        >


            <!-- ================================
                 LEFT NAVIGATION
            ================================= -->

            <ul class="navbar-nav me-auto mb-2 mb-lg-0">


                <!-- DASHBOARD -->

                <li class="nav-item">

                    <a
                        href="index.php"
                        class="nav-link <?php echo ($currentPage ?? '') === 'dashboard' ? 'active' : ''; ?>"
                    >

                        <i class="bi bi-speedometer2 me-1"></i>

                        Dashboard

                    </a>

                </li>


                <!-- PRODUCTS -->

                <li class="nav-item">

                    <a
                        href="products.php"
                        class="nav-link <?php echo ($currentPage ?? '') === 'products' ? 'active' : ''; ?>"
                    >

                        <i class="bi bi-box-seam me-1"></i>

                        Products

                    </a>

                </li>


                <!-- CATEGORIES -->

                <li class="nav-item">

                    <a
                        href="categories.php"
                        class="nav-link <?php echo ($currentPage ?? '') === 'categories' ? 'active' : ''; ?>"
                    >

                        <i class="bi bi-grid me-1"></i>

                        Categories

                    </a>

                </li>


                <!-- ORDERS -->

                <li class="nav-item">

                    <a
                        href="orders.php"
                        class="nav-link <?php echo ($currentPage ?? '') === 'orders' ? 'active' : ''; ?>"
                    >

                        <i class="bi bi-cart-check me-1"></i>

                        Orders

                    </a>

                </li>


                <!-- USERS -->

                <li class="nav-item">

                    <a
                        href="users.php"
                        class="nav-link <?php echo ($currentPage ?? '') === 'users' ? 'active' : ''; ?>"
                    >

                        <i class="bi bi-people me-1"></i>

                        Users

                    </a>

                </li>


                <!-- INVENTORY -->

                <li class="nav-item">

                    <a
                        href="inventory.php"
                        class="nav-link <?php echo ($currentPage ?? '') === 'inventory' ? 'active' : ''; ?>"
                    >

                        <i class="bi bi-boxes me-1"></i>

                        Inventory

                    </a>

                </li>


                <!-- MESSAGES -->

                <li class="nav-item">

                    <a
                        href="messages.php"
                        class="nav-link <?php echo ($currentPage ?? '') === 'messages' ? 'active' : ''; ?>"
                    >

                        <i class="bi bi-envelope me-1"></i>

                        Messages

                    </a>

                </li>


            </ul>


            <!-- ================================
                 RIGHT SIDE
            ================================= -->

            <div class="d-flex align-items-center">


                <!-- ADMIN USER -->

                <span class="admin-user">

                    <i class="bi bi-person-circle me-1"></i>

                    <?php

                    echo htmlspecialchars(
                        $_SESSION["user_name"] ?? "Admin"
                    );

                    ?>

                </span>


                <!-- WEBSITE -->

                <a
                    href="/ExotiVeg/index.php"
                    target="_blank"
                    class="btn btn-light btn-sm admin-website-btn"
                >

                    <i class="bi bi-shop me-1"></i>

                    Website

                </a>


                <!-- LOGOUT -->

                <a
                    href="/ExotiVeg/logout.php"
                    class="btn btn-danger btn-sm admin-logout-btn"
                >

                    <i class="bi bi-box-arrow-right me-1"></i>

                    Logout

                </a>


            </div>


        </div>

    </div>

</nav>


<!-- =====================================================
     PAGE CONTENT START
===================================================== -->

<main class="admin-content">