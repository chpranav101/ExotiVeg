<?php

session_start();

require_once "includes/db.php";

$pageTitle = "My Wishlist | ExotiVeg";
$currentPage = "wishlist";

/*
|--------------------------------------------------------------------------
| Check Login
|--------------------------------------------------------------------------
*/

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$userId = $_SESSION["user_id"];

/*
|--------------------------------------------------------------------------
| Add Product to Wishlist
|--------------------------------------------------------------------------
*/

if (isset($_GET["add"])) {

    $productId = (int) $_GET["add"];

    if ($productId > 0) {

        $stmt = $conn->prepare("
            SELECT id
            FROM products
            WHERE id = :id
            AND status = 'active'
            LIMIT 1
        ");

        $stmt->execute([
            ":id" => $productId
        ]);

        $productExists = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($productExists) {

            $stmt = $conn->prepare("
                INSERT IGNORE INTO wishlist
                (
                    user_id,
                    product_id
                )
                VALUES
                (
                    :user_id,
                    :product_id
                )
            ");

            $stmt->execute([
                ":user_id" => $userId,
                ":product_id" => $productId
            ]);
        }
    }

    header("Location: wishlist.php");
    exit;
}


/*
|--------------------------------------------------------------------------
| Remove Product from Wishlist
|--------------------------------------------------------------------------
*/

if (isset($_GET["remove"])) {

    $productId = (int) $_GET["remove"];

    if ($productId > 0) {

        $stmt = $conn->prepare("
            DELETE FROM wishlist
            WHERE user_id = :user_id
            AND product_id = :product_id
        ");

        $stmt->execute([
            ":user_id" => $userId,
            ":product_id" => $productId
        ]);
    }

    header("Location: wishlist.php");
    exit;
}


/*
|--------------------------------------------------------------------------
| Fetch Wishlist Products
|--------------------------------------------------------------------------
*/

$stmt = $conn->prepare("
    SELECT
        products.id,
        products.name,
        products.description,
        products.price,
        products.unit,
        products.stock_quantity,
        products.origin,
        products.shelf_life,
        products.image,
        categories.name AS category_name
    FROM wishlist
    INNER JOIN products
        ON wishlist.product_id = products.id
    LEFT JOIN categories
        ON products.category_id = categories.id
    WHERE wishlist.user_id = :user_id
    AND products.status = 'active'
    ORDER BY wishlist.created_at DESC
");

$stmt->execute([
    ":user_id" => $userId
]);

$wishlistProducts = $stmt->fetchAll(PDO::FETCH_ASSOC);

include "includes/header.php";

?>

<div class="container py-5">

    <!-- Page Heading -->

    <div class="text-center mb-5">

        <h1 class="fw-bold">

            <i class="bi bi-heart-fill text-danger me-2"></i>

            My Wishlist

        </h1>

        <p class="text-muted">

            Save your favorite exotic vegetables for later.

        </p>

    </div>


    <?php if (empty($wishlistProducts)): ?>

        <!-- Empty Wishlist -->

        <div class="text-center py-5">

            <i
                class="bi bi-heart text-muted"
                style="font-size: 80px;"
            ></i>

            <h3 class="mt-4">
                Your Wishlist is Empty
            </h3>

            <p class="text-muted">
                Add products you love to your wishlist.
            </p>

            <a
                href="products.php"
                class="btn btn-success"
            >

                <i class="bi bi-shop me-2"></i>

                Browse Products

            </a>

        </div>

    <?php else: ?>

        <div class="row g-4">

            <?php foreach ($wishlistProducts as $product): ?>

                <div class="col-md-6 col-lg-4">

                    <div class="card product-card h-100 shadow-sm border-0">

                        <!-- Product Image -->

                        <a
                            href="product-details.php?id=<?php echo $product["id"]; ?>"
                            class="text-decoration-none"
                        >

                            <?php if (!empty($product["image"])): ?>

                                <img
                                    src="images/<?php echo htmlspecialchars($product["image"]); ?>"
                                    class="card-img-top product-db-image"
                                    alt="<?php echo htmlspecialchars($product["name"]); ?>"
                                >

                            <?php else: ?>

                                <div class="product-placeholder">

                                    <i class="bi bi-basket"></i>

                                </div>

                            <?php endif; ?>

                        </a>


                        <!-- Product Body -->

                        <div class="card-body d-flex flex-column">

                            <span class="badge bg-light text-success align-self-start mb-2">

                                <?php
                                echo htmlspecialchars(
                                    $product["category_name"] ?? "Vegetables"
                                );
                                ?>

                            </span>


                            <h5 class="card-title">

                                <?php
                                echo htmlspecialchars(
                                    $product["name"]
                                );
                                ?>

                            </h5>


                            <p class="card-text text-muted small">

                                <?php
                                echo htmlspecialchars(
                                    $product["description"] ?? ""
                                );
                                ?>

                            </p>


                            <div class="mt-auto">

                                <div class="mb-2">

                                    <strong class="text-success fs-5">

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


                                <?php if ((float) $product["stock_quantity"] > 0): ?>

                                    <span class="badge bg-success-subtle text-success mb-3">

                                        <i class="bi bi-check-circle me-1"></i>

                                        In Stock

                                    </span>

                                <?php else: ?>

                                    <span class="badge bg-danger-subtle text-danger mb-3">

                                        Out of Stock

                                    </span>

                                <?php endif; ?>


                                <div class="d-flex gap-2">

                                    <?php if ((float) $product["stock_quantity"] > 0): ?>

                                        <a
                                            href="cart.php?add=<?php echo $product["id"]; ?>"
                                            class="btn btn-success flex-grow-1"
                                        >

                                            <i class="bi bi-cart-plus me-1"></i>

                                            Add to Cart

                                        </a>

                                    <?php endif; ?>


                                    <a
                                        href="wishlist.php?remove=<?php echo $product["id"]; ?>"
                                        class="btn btn-outline-danger"
                                        title="Remove from Wishlist"
                                    >

                                        <i class="bi bi-trash"></i>

                                    </a>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            <?php endforeach; ?>

        </div>

    <?php endif; ?>

</div>

<?php include "includes/footer.php"; ?>