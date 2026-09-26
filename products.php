<?php

session_start();

require_once "includes/db.php";

$pageTitle = "Products | ExotiVeg";

$currentPage = "products";

include "includes/header.php";


// =====================================================
// SEARCH AND CATEGORY FILTER
// =====================================================

$search = $_GET['search'] ?? '';

$category = $_GET['category'] ?? '';


// =====================================================
// FETCH CATEGORIES
// =====================================================

$categorySql = "SELECT * FROM categories ORDER BY name ASC";

$categoryStmt = $conn->prepare($categorySql);

$categoryStmt->execute();

$categories = $categoryStmt->fetchAll(PDO::FETCH_ASSOC);


// =====================================================
// FETCH PRODUCTS
// =====================================================

$sql = "SELECT
            products.*,
            categories.name AS category_name
        FROM products
        INNER JOIN categories
            ON products.category_id = categories.id
        WHERE products.status = 'active'";


// Search condition

if (!empty($search)) {

    $sql .= " AND (
                products.name LIKE :search
                OR products.description LIKE :search
              )";

}


// Category condition

if (!empty($category)) {

    $sql .= " AND products.category_id = :category";

}


$sql .= " ORDER BY products.id DESC";


$stmt = $conn->prepare($sql);


// Bind search

if (!empty($search)) {

    $searchValue = "%" . $search . "%";

    $stmt->bindValue(
        ':search',
        $searchValue,
        PDO::PARAM_STR
    );

}


// Bind category

if (!empty($category)) {

    $stmt->bindValue(
        ':category',
        $category,
        PDO::PARAM_INT
    );

}


$stmt->execute();

$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>


<!-- =====================================================
     PAGE HEADER
===================================================== -->

<section class="py-5 bg-light">

    <div class="container text-center">

        <p class="text-success fw-bold small">
            EXPLORE OUR COLLECTION
        </p>

        <h1 class="display-5 fw-bold">
            Exotic Vegetables
        </h1>

        <p class="text-muted">
            Discover premium and fresh vegetables
            for your kitchen.
        </p>

    </div>

</section>


<!-- =====================================================
     SEARCH AND FILTER
===================================================== -->

<section class="py-4">

    <div class="container">

        <form method="GET" action="products.php">

            <div class="row g-3 align-items-end">


                <!-- SEARCH -->

                <div class="col-md-6">

                    <label class="form-label fw-semibold">
                        Search Products
                    </label>

                    <input
                        type="text"
                        name="search"
                        class="form-control"
                        placeholder="Search vegetables..."
                        value="<?php echo htmlspecialchars($search); ?>"
                    >

                </div>


                <!-- CATEGORY -->

                <div class="col-md-4">

                    <label class="form-label fw-semibold">
                        Category
                    </label>

                    <select
                        name="category"
                        class="form-select"
                    >

                        <option value="">
                            All Categories
                        </option>


                        <?php foreach ($categories as $cat): ?>

                            <option
                                value="<?php echo $cat['id']; ?>"
                                <?php
                                if ($category == $cat['id']) {
                                    echo 'selected';
                                }
                                ?>
                            >

                                <?php
                                echo htmlspecialchars(
                                    $cat['name']
                                );
                                ?>

                            </option>

                        <?php endforeach; ?>

                    </select>

                </div>


                <!-- BUTTON -->

                <div class="col-md-2">

                    <button
                        type="submit"
                        class="btn btn-success w-100"
                    >

                        <i class="bi bi-search"></i>

                        Search

                    </button>

                </div>

            </div>

        </form>


        <!-- RESET -->

        <?php if (!empty($search) || !empty($category)): ?>

            <div class="mt-3">

                <a
                    href="products.php"
                    class="btn btn-outline-secondary btn-sm"
                >

                    <i class="bi bi-x-circle"></i>

                    Clear Filters

                </a>

            </div>

        <?php endif; ?>

    </div>

</section>


<!-- =====================================================
     PRODUCTS
===================================================== -->

<section class="pb-5">

    <div class="container">

        <div class="mb-4">

            <h5 class="fw-bold">

                <?php echo count($products); ?>

                Product(s) Found

            </h5>

        </div>


        <div class="row g-4">


            <?php if (count($products) > 0): ?>


                <?php foreach ($products as $product): ?>


                    <div class="col-lg-4 col-md-6">

                        <div class="card product-card h-100 border-0 shadow-sm">


                            <!-- IMAGE -->

                            <?php if (!empty($product['image'])): ?>

                                <a href="product-details.php?id=<?php echo $product['id']; ?>">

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


                            <!-- BODY -->

                            <div class="card-body d-flex flex-column">


                                <small class="text-success fw-semibold">

                                    <?php
                                    echo htmlspecialchars(
                                        $product['category_name']
                                    );
                                    ?>

                                </small>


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


                                <p class="text-muted small">

                                    <?php
                                    echo htmlspecialchars(
                                        $product['description']
                                    );
                                    ?>

                                </p>


                                <div class="small text-muted mb-3">

                                    <div>

                                        <i class="bi bi-geo-alt"></i>

                                        Origin:

                                        <?php
                                        echo htmlspecialchars(
                                            $product['origin']
                                        );
                                        ?>

                                    </div>


                                    <div class="mt-1">

                                        <i class="bi bi-clock"></i>

                                        Shelf Life:

                                        <?php
                                        echo htmlspecialchars(
                                            $product['shelf_life']
                                        );
                                        ?>

                                    </div>

                                </div>


                                <!-- PRICE -->

                                <div class="mt-auto">

                                    <div class="d-flex justify-content-between align-items-center">

                                        <div>

                                            <strong class="fs-5">

                                                ₹<?php
                                                echo number_format(
                                                    $product['price'],
                                                    2
                                                );
                                                ?>

                                            </strong>

                                            <small class="text-muted">

                                                /

                                                <?php
                                                echo htmlspecialchars(
                                                    $product['unit']
                                                );
                                                ?>

                                            </small>

                                        </div>


                                        <div class="d-flex gap-2">

                                            <a
                                                href="cart.php?add=<?php echo $product['id']; ?>"
                                                class="btn btn-success btn-sm flex-grow-1"
                                            >
                                                <i class="bi bi-cart-plus"></i>
                                                Add
                                            </a>

                                            <?php if (isset($_SESSION["user_id"])): ?>

                                                <a
                                                    href="wishlist.php?add=<?php echo $product['id']; ?>"
                                                    class="btn btn-outline-danger btn-sm"
                                                    title="Add to Wishlist"
                                                >
                                                    <i class="bi bi-heart"></i>
                                                </a>

                                            <?php endif; ?>

                                        </div>

                                    </div>


                                    <!-- STOCK -->

                                    <div class="mt-2">

                                        <?php if ($product['stock_quantity'] > 0): ?>

                                            <small class="text-success">

                                                <i class="bi bi-check-circle"></i>

                                                <?php
                                                echo htmlspecialchars(
                                                    $product['stock_quantity']
                                                );
                                                ?>

                                                <?php
                                                echo htmlspecialchars(
                                                    $product['unit']
                                                );
                                                ?>

                                                available

                                            </small>

                                        <?php else: ?>

                                            <small class="text-danger">

                                                Out of Stock

                                            </small>

                                        <?php endif; ?>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>


                <?php endforeach; ?>


            <?php else: ?>


                <div class="col-12">

                    <div class="alert alert-warning text-center">

                        <i class="bi bi-search"></i>

                        No products found.

                    </div>

                </div>


            <?php endif; ?>


        </div>

    </div>

</section>


<?php

include "includes/footer.php";

?>