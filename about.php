<?php

require_once "includes/db.php";

$pageTitle = "About Us | ExotiVeg";

$currentPage = "about";

include "includes/header.php";

?>


<!-- =====================================================
     ABOUT PAGE HEADER
===================================================== -->

<section class="py-5 bg-light">

    <div class="container text-center">

        <p class="text-success fw-bold small">
            ABOUT EXOTIVEG
        </p>

        <h1 class="display-5 fw-bold">
            Freshness Meets Quality
        </h1>

        <p class="text-muted mt-3">
            Your online destination for premium and exotic vegetables.
        </p>

    </div>

</section>


<!-- =====================================================
     ABOUT EXOTIVEG
===================================================== -->

<section class="py-5">

    <div class="container">

        <div class="row align-items-center g-5">


            <!-- LEFT CONTENT -->

            <div class="col-lg-6">

                <p class="text-success fw-bold">
                    WHO WE ARE
                </p>

                <h2 class="fw-bold mb-4">
                    Welcome to ExotiVeg
                </h2>

                <p class="text-muted">

                    ExotiVeg is an online e-commerce platform
                    designed for customers who are looking for
                    premium and exotic vegetables.

                </p>

                <p class="text-muted">

                    The platform provides a simple and convenient
                    way to explore different vegetables, view
                    detailed product information, search products,
                    filter products by category, and add products
                    to a shopping cart.

                </p>

                <p class="text-muted">

                    ExotiVeg focuses on providing a clean,
                    user-friendly and responsive shopping
                    experience.

                </p>

            </div>


            <!-- RIGHT SIDE -->

            <div class="col-lg-6 text-center">

                <div class="p-5 bg-light rounded-4">

                    <i
                        class="bi bi-basket2 text-success"
                        style="font-size: 150px;"
                    ></i>

                    <h4 class="fw-bold mt-4">
                        Premium & Exotic Vegetables
                    </h4>

                    <p class="text-muted mb-0">
                        Quality products for your kitchen.
                    </p>

                </div>

            </div>


        </div>

    </div>

</section>


<!-- =====================================================
     OUR MISSION
===================================================== -->

<section class="py-5 bg-light">

    <div class="container">

        <div class="row align-items-center g-5">


            <!-- ICON -->

            <div class="col-lg-5 text-center">

                <i
                    class="bi bi-bullseye text-success"
                    style="font-size: 130px;"
                ></i>

            </div>


            <!-- CONTENT -->

            <div class="col-lg-7">

                <p class="text-success fw-bold">
                    OUR MISSION
                </p>

                <h2 class="fw-bold mb-3">
                    Making Vegetable Shopping Simple
                </h2>

                <p class="text-muted">

                    Our mission is to create a convenient digital
                    platform where customers can discover and
                    purchase premium and exotic vegetables easily.

                </p>

                <p class="text-muted">

                    We aim to provide an organized product
                    catalogue, useful product information,
                    category-based browsing and a simple
                    shopping cart experience.

                </p>

            </div>


        </div>

    </div>

</section>


<!-- =====================================================
     WHY CHOOSE EXOTIVEG
===================================================== -->

<section class="py-5">

    <div class="container">

        <div class="text-center mb-5">

            <p class="text-success fw-bold small">
                WHY EXOTIVEG
            </p>

            <h2 class="fw-bold">
                Why Choose Our Platform?
            </h2>

            <p class="text-muted">
                Designed with simplicity and convenience in mind.
            </p>

        </div>


        <div class="row g-4">


            <!-- FEATURE 1 -->

            <div class="col-md-6 col-lg-3">

                <div class="card h-100 border-0 shadow-sm text-center p-4">

                    <i
                        class="bi bi-bag-check text-success"
                        style="font-size: 45px;"
                    ></i>

                    <h5 class="fw-bold mt-3">
                        Easy Shopping
                    </h5>

                    <p class="text-muted small mb-0">

                        Browse and explore products
                        conveniently.

                    </p>

                </div>

            </div>


            <!-- FEATURE 2 -->

            <div class="col-md-6 col-lg-3">

                <div class="card h-100 border-0 shadow-sm text-center p-4">

                    <i
                        class="bi bi-search text-success"
                        style="font-size: 45px;"
                    ></i>

                    <h5 class="fw-bold mt-3">
                        Easy Search
                    </h5>

                    <p class="text-muted small mb-0">

                        Quickly find products using
                        search and category filters.

                    </p>

                </div>

            </div>


            <!-- FEATURE 3 -->

            <div class="col-md-6 col-lg-3">

                <div class="card h-100 border-0 shadow-sm text-center p-4">

                    <i
                        class="bi bi-info-circle text-success"
                        style="font-size: 45px;"
                    ></i>

                    <h5 class="fw-bold mt-3">
                        Product Details
                    </h5>

                    <p class="text-muted small mb-0">

                        View price, origin, shelf life,
                        stock and other details.

                    </p>

                </div>

            </div>


            <!-- FEATURE 4 -->

            <div class="col-md-6 col-lg-3">

                <div class="card h-100 border-0 shadow-sm text-center p-4">

                    <i
                        class="bi bi-cart-check text-success"
                        style="font-size: 45px;"
                    ></i>

                    <h5 class="fw-bold mt-3">
                        Shopping Cart
                    </h5>

                    <p class="text-muted small mb-0">

                        Add products to the cart and
                        view the total amount.

                    </p>

                </div>

            </div>


        </div>

    </div>

</section>





<!-- =====================================================
     CALL TO ACTION
===================================================== -->

<section class="py-5">

    <div class="container">

        <div class="bg-success text-white rounded-4 p-5 text-center">

            <h2 class="fw-bold">
                Explore Our Products
            </h2>

            <p class="mb-4">

                Discover premium and exotic vegetables
                available on ExotiVeg.

            </p>

            <a
                href="products.php"
                class="btn btn-light btn-lg px-4"
            >

                <i class="bi bi-bag"></i>

                Browse Products

            </a>

        </div>

    </div>

</section>


<?php

include "includes/footer.php";

?>