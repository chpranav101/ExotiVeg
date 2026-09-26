<?php

require_once "includes/db.php";

$pageTitle = "Home | ExotiVeg";

$currentPage = "home";


// =====================================================
// FETCH PRODUCTS FROM DATABASE
// =====================================================

$sql = "SELECT
            products.*,
            categories.name AS category_name
        FROM products
        INNER JOIN categories
            ON products.category_id = categories.id
        WHERE products.status = 'active'
        ORDER BY products.id DESC
        LIMIT 4";

$stmt = $conn->prepare($sql);

$stmt->execute();

$homeProducts = $stmt->fetchAll(PDO::FETCH_ASSOC);


// =====================================================
// HEADER
// =====================================================

include "includes/header.php";

?>


<!-- =====================================================
     HERO SECTION
===================================================== -->

<section class="py-5">

    <div class="container">

        <div class="row align-items-center min-vh-75">


            <!-- HERO CONTENT -->

            <div class="col-lg-6">

                <p class="text-success fw-bold text-uppercase">

                    Fresh • Premium • Exotic

                </p>


                <h1 class="display-3 fw-bold">

                    Discover the
                    <span class="text-success">
                        Extraordinary
                    </span>

                </h1>


                <p class="lead text-muted mt-4">

                    Explore premium and exotic vegetables
                    carefully selected for freshness, quality,
                    and exceptional taste.

                </p>


                <div class="mt-4">

                    <a
                        href="products.php"
                        class="btn btn-success btn-lg px-4"
                    >

                        <i class="bi bi-bag"></i>

                        Shop Now

                    </a>


                    <a
                        href="categories.php"
                        class="btn btn-outline-success btn-lg px-4 ms-2"
                    >

                        Explore Categories

                    </a>

                </div>

            </div>


            <!-- HERO IMAGE / ICON -->

            <div class="col-lg-6 text-center mt-5 mt-lg-0">

                <div class="p-5 rounded-4 bg-light">

                    <i
                        class="bi bi-basket2 text-success"
                        style="font-size: 180px;"
                    ></i>

                    <h4 class="fw-bold mt-3">

                        Freshness Meets Quality

                    </h4>

                    <p class="text-muted">

                        Premium vegetables for your kitchen.

                    </p>

                </div>

            </div>

        </div>

    </div>

</section>



<!-- =====================================================
     FEATURES
===================================================== -->

<section class="py-5 bg-light">

    <div class="container">

        <div class="row g-4">


            <!-- FEATURE 1 -->

            <div class="col-md-4">

                <div class="text-center p-4">

                    <i
                        class="bi bi-flower1 text-success"
                        style="font-size: 45px;"
                    ></i>

                    <h5 class="fw-bold mt-3">

                        Premium Quality

                    </h5>

                    <p class="text-muted">

                        Carefully selected premium and
                        exotic vegetables.

                    </p>

                </div>

            </div>


            <!-- FEATURE 2 -->

            <div class="col-md-4">

                <div class="text-center p-4">

                    <i
                        class="bi bi-truck text-success"
                        style="font-size: 45px;"
                    ></i>

                    <h5 class="fw-bold mt-3">

                        Fresh Delivery

                    </h5>

                    <p class="text-muted">

                        Fresh products delivered conveniently
                        to your doorstep.

                    </p>

                </div>

            </div>


            <!-- FEATURE 3 -->

            <div class="col-md-4">

                <div class="text-center p-4">

                    <i
                        class="bi bi-shield-check text-success"
                        style="font-size: 45px;"
                    ></i>

                    <h5 class="fw-bold mt-3">

                        Trusted Products

                    </h5>

                    <p class="text-muted">

                        Quality-focused products for your
                        everyday kitchen needs.

                    </p>

                </div>

            </div>

        </div>

    </div>

</section>



<!-- =====================================================
     POPULAR PRODUCTS
===================================================== -->

<section class="py-5">

    <div class="container">


        <!-- SECTION HEADING -->

        <div class="text-center mb-5">

            <p class="text-success fw-bold small">

                EXPLORE OUR COLLECTION

            </p>


            <h2 class="display-5 fw-bold">

                Popular Exotic Vegetables

            </h2>


            <p class="text-muted">

                Discover something extraordinary
                for your kitchen.

            </p>

        </div>



        <!-- PRODUCTS -->

        <div class="row g-4">


            <?php if (count($homeProducts) > 0): ?>


                <?php foreach ($homeProducts as $product): ?>


                    <div class="col-lg-3 col-md-6">


                        <div class="card product-card h-100 border-0 shadow-sm">


                            <!-- PRODUCT IMAGE -->

                            <?php if (!empty($product['image'])): ?>

                                <a
                                    href="product-details.php?id=<?php echo $product['id']; ?>"
                                >

                                    <img
                                        src="images/<?php echo htmlspecialchars($product['image']); ?>"
                                        class="card-img-top product-db-image"
                                        alt="<?php echo htmlspecialchars($product['name']); ?>"
                                    >

                                </a>

                            <?php else: ?>

                                <div class="product-placeholder">

                                    <i class="bi bi-basket2"></i>

                                </div>

                            <?php endif; ?>



                            <!-- PRODUCT BODY -->

                            <div class="card-body d-flex flex-column">


                                <!-- CATEGORY -->

                                <small class="text-success fw-semibold">

                                    <?php

                                    echo htmlspecialchars(
                                        $product['category_name']
                                    );

                                    ?>

                                </small>



                                <!-- PRODUCT NAME -->

                                <h5 class="card-title mt-2">


                                    <a
                                        href="product-details.php?id=<?php echo $product['id']; ?>"
                                        class="text-decoration-none text-dark"
                                    >

                                        <?php

                                        echo htmlspecialchars(
                                            $product['name']
                                        );

                                        ?>

                                    </a>


                                </h5>



                                <!-- DESCRIPTION -->

                                <p class="text-muted small">

                                    <?php

                                    echo htmlspecialchars(
                                        $product['description']
                                    );

                                    ?>

                                </p>



                                <!-- PRICE AND CART -->

                                <div class="mt-auto">


                                    <div
                                        class="d-flex justify-content-between align-items-center"
                                    >


                                        <!-- PRICE -->

                                        <strong class="fs-6">

                                            ₹<?php

                                            echo number_format(
                                                $product['price'],
                                                2
                                            );

                                            ?>


                                            <small class="text-muted">

                                                /

                                                <?php

                                                echo htmlspecialchars(
                                                    $product['unit']
                                                );

                                                ?>

                                            </small>

                                        </strong>



                                        <!-- ADD TO CART -->

                                        <?php if ($product['stock_quantity'] > 0): ?>

                                            <a
                                                href="cart.php?add=<?php echo $product['id']; ?>"
                                                class="btn btn-success btn-sm"
                                            >

                                                <i class="bi bi-cart-plus"></i>

                                                Add

                                            </a>

                                        <?php else: ?>

                                            <button
                                                class="btn btn-secondary btn-sm"
                                                disabled
                                            >

                                                Out of Stock

                                            </button>

                                        <?php endif; ?>


                                    </div>


                                </div>


                            </div>


                        </div>


                    </div>


                <?php endforeach; ?>


            <?php else: ?>


                <!-- NO PRODUCTS -->

                <div class="col-12">

                    <div class="alert alert-warning text-center">

                        <i class="bi bi-exclamation-circle"></i>

                        No products available at the moment.

                    </div>

                </div>


            <?php endif; ?>


        </div>



        <!-- VIEW ALL PRODUCTS -->

        <div class="text-center mt-5">

            <a
                href="products.php"
                class="btn btn-outline-success px-4"
            >

                View All Products

                <i class="bi bi-arrow-right"></i>

            </a>

        </div>


    </div>

</section>



<!-- =====================================================
     ABOUT EXOTIVEG
===================================================== -->

<section class="py-5 bg-light">

    <div class="container">

        <div class="row align-items-center">


            <!-- CONTENT -->

            <div class="col-lg-6">

                <p class="text-success fw-bold">

                    ABOUT EXOTIVEG

                </p>


                <h2 class="fw-bold">

                    Freshness Meets Quality

                </h2>


                <p class="text-muted">

                    ExotiVeg is an online platform designed
                    to provide customers with premium and
                    exotic vegetables in a simple and
                    convenient way.

                </p>


                <p class="text-muted">

                    Customers can explore products, search
                    by category, view product details and
                    add vegetables to their shopping cart.

                </p>


                <a
                    href="products.php"
                    class="btn btn-success"
                >

                    Explore Products

                </a>

            </div>


            <!-- ICON -->

            <div class="col-lg-6 text-center mt-4 mt-lg-0">

                <i
                    class="bi bi-basket2 text-success"
                    style="font-size: 150px;"
                ></i>

            </div>


        </div>

    </div>

</section>



<!-- =====================================================
     CONTACT / CTA
===================================================== -->

<section class="py-5">

    <div class="container text-center">


        <p class="text-success fw-bold">

            GET IN TOUCH

        </p>


        <h2 class="fw-bold">

            Have Questions?

        </h2>


        <p class="text-muted">

            We are here to help you with your fresh
            vegetable shopping experience.

        </p>



        <div class="row justify-content-center mt-4">


            <!-- EMAIL -->

            <div class="col-md-4">

                <i
                    class="bi bi-envelope text-success fs-2"
                ></i>


                <h5 class="mt-2">

                    Email

                </h5>


                <p class="text-muted">

                    support@exotiveg.com

                </p>

            </div>



            <!-- PHONE -->

            <div class="col-md-4">

                <i
                    class="bi bi-telephone text-success fs-2"
                ></i>


                <h5 class="mt-2">

                    Phone

                </h5>


                <p class="text-muted">

                    +91 98765 43210

                </p>

            </div>



            <!-- LOCATION -->

            <div class="col-md-4">

                <i
                    class="bi bi-geo-alt text-success fs-2"
                ></i>


                <h5 class="mt-2">

                    Location

                </h5>


                <p class="text-muted">

                    Pune, Maharashtra

                </p>

            </div>


        </div>


    </div>

</section>



<?php

// =====================================================
// FOOTER
// =====================================================

include "includes/footer.php";

?>