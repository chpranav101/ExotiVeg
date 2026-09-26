<?php

session_start();

require_once "includes/db.php";

/*
|--------------------------------------------------------------------------
| Get Product ID
|--------------------------------------------------------------------------
*/

$productId = $_GET['id'] ?? 0;

if (!is_numeric($productId) || $productId <= 0) {
    header("Location: products.php");
    exit;
}

/*
|--------------------------------------------------------------------------
| Fetch Product
|--------------------------------------------------------------------------
*/

$sql = "SELECT
            products.*,
            categories.name AS category_name
        FROM products
        INNER JOIN categories
            ON products.category_id = categories.id
        WHERE products.id = :id
        AND products.status = 'active'
        LIMIT 1";

$stmt = $conn->prepare($sql);
$stmt->bindValue(':id', (int)$productId, PDO::PARAM_INT);
$stmt->execute();

$product = $stmt->fetch(PDO::FETCH_ASSOC);

/*
|--------------------------------------------------------------------------
| Product Not Found
|--------------------------------------------------------------------------
*/

if (!$product) {
    header("Location: products.php");
    exit;
}

/*
|--------------------------------------------------------------------------
| Page Title
|--------------------------------------------------------------------------
*/

$pageTitle = $product['name'] . " | ExotiVeg";

require_once "includes/header.php";

?>

<!--
|--------------------------------------------------------------------------
| Product Details Section
|--------------------------------------------------------------------------
-->

<div class="container py-5">

    <div class="row g-5 align-items-start">

        <!-- ==========================================================
             Product Image
        =========================================================== -->

        <div class="col-lg-6">

            <div
                class="card border-0 shadow-sm h-100"
                style="border-radius: 12px;"
            >

                <div
                    class="d-flex justify-content-center align-items-center p-4"
                    style="min-height: 500px;"
                >

                    <?php if (!empty($product['image'])): ?>

                        <img
                            src="images/<?php echo htmlspecialchars($product['image']); ?>"
                            alt="<?php echo htmlspecialchars($product['name']); ?>"
                            class="img-fluid rounded"
                            style="
                                max-height: 450px;
                                width: 100%;
                                object-fit: contain;
                            "
                        >

                    <?php else: ?>

                        <div class="text-center text-muted">

                            <i
                                class="bi bi-image"
                                style="font-size: 80px;"
                            ></i>

                            <p class="mt-3">
                                No Image Available
                            </p>

                        </div>

                    <?php endif; ?>

                </div>

            </div>

        </div>


        <!-- ==========================================================
             Product Information
        =========================================================== -->

        <div class="col-lg-6">

            <!-- Category -->

            <div class="mb-2">

                <span class="text-success fw-semibold">

                    <?php echo htmlspecialchars($product['category_name']); ?>

                </span>

            </div>


            <!-- Product Name -->

            <h1 class="fw-bold mb-3">

                <?php echo htmlspecialchars($product['name']); ?>

            </h1>


            <!-- Description -->

            <p class="text-muted fs-5 mb-4">

                <?php echo htmlspecialchars($product['description']); ?>

            </p>


            <!-- Price -->

            <div class="mb-4">

                <span class="fs-2 fw-bold text-success">

                    ₹<?php echo number_format($product['price'], 2); ?>

                </span>

                <span class="text-muted ms-2">

                    / <?php echo htmlspecialchars($product['unit']); ?>

                </span>

            </div>


            <hr>


            <!-- ======================================================
                 Product Information Cards
            ======================================================= -->

            <div class="row g-3 mb-4">

                <!-- Origin -->

                <div class="col-md-6">

                    <div class="border rounded p-3 h-100">

                        <div class="text-muted mb-1">

                            <i class="bi bi-geo-alt text-success me-2"></i>

                            Origin

                        </div>

                        <div class="fw-semibold">

                            <?php echo htmlspecialchars($product['origin']); ?>

                        </div>

                    </div>

                </div>


                <!-- Shelf Life -->

                <div class="col-md-6">

                    <div class="border rounded p-3 h-100">

                        <div class="text-muted mb-1">

                            <i class="bi bi-clock text-success me-2"></i>

                            Shelf Life

                        </div>

                        <div class="fw-semibold">

                            <?php echo htmlspecialchars($product['shelf_life']); ?>

                        </div>

                    </div>

                </div>


                <!-- Available Stock -->

                <div class="col-md-6">

                    <div class="border rounded p-3 h-100">

                        <div class="text-muted mb-1">

                            <i class="bi bi-box-seam text-success me-2"></i>

                            Available Stock

                        </div>

                        <div class="fw-semibold text-success">

                            <?php echo number_format($product['stock_quantity'], 2); ?>

                            <?php echo htmlspecialchars($product['unit']); ?>

                        </div>

                    </div>

                </div>


                <!-- Category -->

                <div class="col-md-6">

                    <div class="border rounded p-3 h-100">

                        <div class="text-muted mb-1">

                            <i class="bi bi-grid text-success me-2"></i>

                            Category

                        </div>

                        <div class="fw-semibold">

                            <?php echo htmlspecialchars($product['category_name']); ?>

                        </div>

                    </div>

                </div>

            </div>


            <!-- ======================================================
                 Action Buttons
            ======================================================= -->

            <?php if ($product['stock_quantity'] > 0): ?>

                <!-- First Row: Add Cart + Wishlist -->

                <div class="d-flex align-items-center gap-3 flex-wrap">

                    <!-- Add To Cart -->

                    <a
                        href="cart.php?add=<?php echo $product['id']; ?>"
                        class="btn btn-success btn-lg"
                    >

                        <i class="bi bi-cart-plus me-2"></i>

                        Add to Cart

                    </a>


                    <!-- Wishlist -->

                    <?php if (isset($_SESSION["user_id"])): ?>

                        <a
                            href="wishlist.php?add=<?php echo $product['id']; ?>"
                            class="btn btn-outline-danger btn-lg"
                            title="Add to Wishlist"
                        >

                            <i class="bi bi-heart"></i>

                        </a>

                    <?php endif; ?>

                </div>


                <!-- Space Between Rows -->

                <div class="mt-3">

                    <!-- Back To Products -->

                    <a
                        href="products.php"
                        class="btn btn-outline-secondary btn-lg"
                    >

                        <i class="bi bi-arrow-left me-2"></i>

                        Back to Products

                    </a>

                </div>


            <?php else: ?>

                <!-- Out Of Stock -->

                <div class="mb-3">

                    <button
                        type="button"
                        class="btn btn-secondary btn-lg"
                        disabled
                    >

                        <i class="bi bi-x-circle me-2"></i>

                        Out of Stock

                    </button>

                </div>


                <!-- Back To Products -->

                <div class="mt-3">

                    <a
                        href="products.php"
                        class="btn btn-outline-secondary btn-lg"
                    >

                        <i class="bi bi-arrow-left me-2"></i>

                        Back to Products

                    </a>

                </div>

            <?php endif; ?>

        </div>

    </div>

</div>


<?php

require_once "includes/footer.php";

?>