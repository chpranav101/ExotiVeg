<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


/* =====================================================
   CART COUNT
===================================================== */

$cartCount = 0;

if (isset($_SESSION["user_id"])) {

    /*
     * Each logged-in user has a separate cart.
     *
     * Example:
     * $_SESSION["carts"][1]
     * $_SESSION["carts"][2]
     */

    $userId = $_SESSION["user_id"];

    if (
        isset($_SESSION["carts"]) &&
        isset($_SESSION["carts"][$userId]) &&
        is_array($_SESSION["carts"][$userId])
    ) {
        $cartCount = array_sum($_SESSION["carts"][$userId]);
    }
}


/* =====================================================
   LOGIN STATUS
===================================================== */

$isLoggedIn = isset($_SESSION["user_id"]);


/* =====================================================
   WISHLIST COUNT
===================================================== */

$wishlistCount = 0;

if ($isLoggedIn) {

    $wishlistStmt = $conn->prepare("
        SELECT COUNT(*)
        FROM wishlist
        WHERE user_id = :user_id
    ");

    $wishlistStmt->execute([
        ":user_id" => $_SESSION["user_id"]
    ]);

    $wishlistCount = (int) $wishlistStmt->fetchColumn();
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
        <?php echo htmlspecialchars($pageTitle ?? "ExotiVeg"); ?>
    </title>


    <!-- Bootstrap CSS -->

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >


    <!-- Bootstrap Icons -->

    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
    >


    <!-- Custom CSS -->

    <link
        rel="stylesheet"
        href="css/style.css"
    >

</head>


<body>


<!-- =====================================================
     NAVBAR
===================================================== -->

<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top">

    <div class="container">


        <!-- LOGO -->

        <a
            class="navbar-brand fw-bold text-success"
            href="index.php"
        >

            <i class="bi bi-shop me-2"></i>

            ExotiVeg

        </a>


        <!-- MOBILE TOGGLE -->

        <button
            class="navbar-toggler"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#mainNavbar"
            aria-controls="mainNavbar"
            aria-expanded="false"
            aria-label="Toggle navigation"
        >

            <span class="navbar-toggler-icon"></span>

        </button>


        <!-- NAVIGATION -->

        <div
            class="collapse navbar-collapse"
            id="mainNavbar"
        >


            <!-- LEFT NAVIGATION -->

            <ul class="navbar-nav me-auto mb-2 mb-lg-0">


                <!-- HOME -->

                <li class="nav-item">

                    <a
                        class="nav-link <?php echo ($currentPage ?? '') === 'home' ? 'active' : ''; ?>"
                        href="index.php"
                    >

                        Home

                    </a>

                </li>


                <!-- PRODUCTS -->

                <li class="nav-item">

                    <a
                        class="nav-link <?php echo ($currentPage ?? '') === 'products' ? 'active' : ''; ?>"
                        href="products.php"
                    >

                        Products

                    </a>

                </li>


                <!-- CATEGORIES -->

                <li class="nav-item dropdown">

                    <a
                        class="nav-link dropdown-toggle"
                        href="#"
                        role="button"
                        data-bs-toggle="dropdown"
                        aria-expanded="false"
                    >

                        Categories

                    </a>


                    <ul class="dropdown-menu">


                        <li>

                            <a
                                class="dropdown-item"
                                href="categories.php"
                            >

                                All Categories

                            </a>

                        </li>


                        <li>

                            <a
                                class="dropdown-item"
                                href="products.php?category=1"
                            >

                                Leafy Greens

                            </a>

                        </li>


                        <li>

                            <a
                                class="dropdown-item"
                                href="products.php?category=2"
                            >

                                Premium Vegetables

                            </a>

                        </li>


                        <li>

                            <a
                                class="dropdown-item"
                                href="products.php?category=4"
                            >

                                Mushrooms

                            </a>

                        </li>


                        <li>

                            <a
                                class="dropdown-item"
                                href="products.php?category=5"
                            >

                                Salad Vegetables

                            </a>

                        </li>

                    </ul>

                </li>


                <!-- ABOUT -->

                <li class="nav-item">

                    <a
                        class="nav-link <?php echo ($currentPage ?? '') === 'about' ? 'active' : ''; ?>"
                        href="about.php"
                    >

                        About

                    </a>

                </li>


                <!-- CONTACT -->

                <li class="nav-item">

                    <a
                        class="nav-link <?php echo ($currentPage ?? '') === 'contact' ? 'active' : ''; ?>"
                        href="contact.php"
                    >

                        Contact

                    </a>

                </li>

            </ul>


            <!-- RIGHT NAVIGATION -->

            <div class="d-flex align-items-center">


                <?php if ($isLoggedIn): ?>


                    <!-- WISHLIST -->

                    <a
                        href="wishlist.php"
                        class="position-relative text-dark text-decoration-none me-3"
                        title="Wishlist"
                    >

                        <i class="bi bi-heart fs-5"></i>


                        <span
                            class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-success"
                        >

                            <?php echo $wishlistCount; ?>

                        </span>

                    </a>


                    <!-- CART -->

                    <a
                        href="cart.php"
                        class="position-relative text-dark text-decoration-none me-3"
                        title="Shopping Cart"
                    >

                        <i class="bi bi-cart3 fs-5"></i>


                        <span
                            class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-success"
                        >

                            <?php echo $cartCount; ?>

                        </span>

                    </a>


                    <!-- USER DROPDOWN -->

                    <div class="dropdown">

                        <button
                            class="btn btn-outline-success dropdown-toggle"
                            type="button"
                            data-bs-toggle="dropdown"
                            aria-expanded="false"
                        >

                            <i class="bi bi-person-circle me-1"></i>

                            <?php
                            echo htmlspecialchars(
                                $_SESSION["user_name"]
                            );
                            ?>

                        </button>


                        <ul class="dropdown-menu dropdown-menu-end">


                            <li>

                                <a
                                    class="dropdown-item"
                                    href="profile.php"
                                >

                                    <i class="bi bi-person me-2"></i>

                                    Profile

                                </a>

                            </li>


                            <li>

                                <a
                                    class="dropdown-item"
                                    href="orders.php"
                                >

                                    <i class="bi bi-box-seam me-2"></i>

                                    My Orders

                                </a>

                            </li>


                            <li>
                                <hr class="dropdown-divider">
                            </li>


                            <li>

                                <a
                                    class="dropdown-item text-danger"
                                    href="logout.php"
                                >

                                    <i class="bi bi-box-arrow-right me-2"></i>

                                    Logout

                                </a>

                            </li>

                        </ul>

                    </div>


                <?php else: ?>


                    <!-- LOGIN -->

                    <a
                        href="login.php"
                        class="btn btn-outline-success btn-sm me-2"
                    >

                        <i class="bi bi-box-arrow-in-right me-1"></i>

                        Login

                    </a>


                    <!-- REGISTER -->

                    <a
                        href="register.php"
                        class="btn btn-success btn-sm"
                    >

                        <i class="bi bi-person-plus me-1"></i>

                        Register

                    </a>


                <?php endif; ?>


            </div>

        </div>

    </div>

</nav>


<!-- =====================================================
     PAGE CONTENT START
===================================================== -->

<main>