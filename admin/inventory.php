<?php

session_start();

require_once "../includes/db.php";


/* =====================================================
   PAGE SETTINGS
===================================================== */

$pageTitle = "Manage Inventory | ExotiVeg";
$currentPage = "inventory";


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
   UPDATE STOCK
===================================================== */

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if (isset($_POST["update_stock"])) {

        $productId = (int) ($_POST["product_id"] ?? 0);
        $newStock = trim($_POST["stock_quantity"] ?? "");


        if (
            $productId > 0 &&
            $newStock !== "" &&
            is_numeric($newStock) &&
            (float) $newStock >= 0
        ) {

            $newStock = (float) $newStock;


            $stmt = $conn->prepare("
                UPDATE products
                SET stock_quantity = :stock_quantity
                WHERE id = :id
            ");

            $stmt->execute([
                ":stock_quantity" => $newStock,
                ":id" => $productId
            ]);


            header("Location: inventory.php?updated=1");
            exit;
        }


        header("Location: inventory.php?error=invalid_stock");
        exit;
    }
}


/* =====================================================
   FETCH PRODUCTS
===================================================== */

$stmt = $conn->prepare("
    SELECT
        products.id,
        products.name,
        products.price,
        products.unit,
        products.stock_quantity,
        products.status,
        categories.name AS category_name
    FROM products
    LEFT JOIN categories
        ON products.category_id = categories.id
    ORDER BY products.id DESC
");

$stmt->execute();

$products = $stmt->fetchAll(PDO::FETCH_ASSOC);


/* =====================================================
   INVENTORY STATISTICS
===================================================== */

$totalProducts = count($products);

$inStock = 0;
$lowStock = 0;
$outOfStock = 0;


foreach ($products as $product) {

    $stock = (float) $product["stock_quantity"];

    if ($stock <= 0) {

        $outOfStock++;

    } elseif ($stock <= 5) {

        $lowStock++;

    } else {

        $inStock++;
    }
}


/* =====================================================
   ADMIN HEADER
===================================================== */

require_once "includes/admin_header.php";

?>


<div class="container py-4">


    <!-- =================================================
         PAGE HEADER
    ================================================== -->

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4">

        <div>

            <h2 class="fw-bold mb-1">

                <i class="bi bi-boxes text-success me-2"></i>

                Manage Inventory

            </h2>

            <p class="text-muted mb-0">

                Monitor product stock and update inventory quantities.

            </p>

        </div>


        <div class="mt-3 mt-md-0">

            <span class="badge bg-success fs-6">

                <?php echo $totalProducts; ?>

                Products

            </span>

        </div>

    </div>


    <!-- =================================================
         SUCCESS MESSAGE
    ================================================== -->

    <?php if (isset($_GET["updated"])): ?>

        <div
            class="alert alert-success alert-dismissible fade show"
            role="alert"
        >

            <i class="bi bi-check-circle me-2"></i>

            Product stock updated successfully.

            <button
                type="button"
                class="btn-close"
                data-bs-dismiss="alert"
            ></button>

        </div>

    <?php endif; ?>


    <!-- =================================================
         ERROR MESSAGE
    ================================================== -->

    <?php if (isset($_GET["error"])): ?>

        <div
            class="alert alert-danger alert-dismissible fade show"
            role="alert"
        >

            <i class="bi bi-exclamation-triangle me-2"></i>

            Please enter a valid stock quantity.

            <button
                type="button"
                class="btn-close"
                data-bs-dismiss="alert"
            ></button>

        </div>

    <?php endif; ?>


    <!-- =================================================
         INVENTORY STATISTICS
    ================================================== -->

    <div class="row g-4 mb-4">


        <!-- TOTAL PRODUCTS -->

        <div class="col-md-6 col-xl-3">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-body">

                    <div class="d-flex justify-content-between align-items-center">

                        <div>

                            <p class="text-muted mb-1">
                                Total Products
                            </p>

                            <h3 class="fw-bold mb-0">

                                <?php echo $totalProducts; ?>

                            </h3>

                        </div>


                        <div
                            class="bg-success bg-opacity-10 text-success rounded-circle d-flex align-items-center justify-content-center"
                            style="width: 50px; height: 50px;"
                        >

                            <i class="bi bi-box-seam fs-4"></i>

                        </div>

                    </div>

                </div>

            </div>

        </div>


        <!-- IN STOCK -->

        <div class="col-md-6 col-xl-3">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-body">

                    <div class="d-flex justify-content-between align-items-center">

                        <div>

                            <p class="text-muted mb-1">
                                In Stock
                            </p>

                            <h3 class="fw-bold text-success mb-0">

                                <?php echo $inStock; ?>

                            </h3>

                        </div>


                        <div
                            class="bg-success bg-opacity-10 text-success rounded-circle d-flex align-items-center justify-content-center"
                            style="width: 50px; height: 50px;"
                        >

                            <i class="bi bi-check-circle fs-4"></i>

                        </div>

                    </div>

                </div>

            </div>

        </div>


        <!-- LOW STOCK -->

        <div class="col-md-6 col-xl-3">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-body">

                    <div class="d-flex justify-content-between align-items-center">

                        <div>

                            <p class="text-muted mb-1">
                                Low Stock
                            </p>

                            <h3 class="fw-bold text-warning mb-0">

                                <?php echo $lowStock; ?>

                            </h3>

                        </div>


                        <div
                            class="bg-warning bg-opacity-10 text-warning rounded-circle d-flex align-items-center justify-content-center"
                            style="width: 50px; height: 50px;"
                        >

                            <i class="bi bi-exclamation-triangle fs-4"></i>

                        </div>

                    </div>

                </div>

            </div>

        </div>


        <!-- OUT OF STOCK -->

        <div class="col-md-6 col-xl-3">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-body">

                    <div class="d-flex justify-content-between align-items-center">

                        <div>

                            <p class="text-muted mb-1">
                                Out of Stock
                            </p>

                            <h3 class="fw-bold text-danger mb-0">

                                <?php echo $outOfStock; ?>

                            </h3>

                        </div>


                        <div
                            class="bg-danger bg-opacity-10 text-danger rounded-circle d-flex align-items-center justify-content-center"
                            style="width: 50px; height: 50px;"
                        >

                            <i class="bi bi-x-circle fs-4"></i>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>


    <!-- =================================================
         INVENTORY TABLE
    ================================================== -->

    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white border-0 py-3">

            <h5 class="fw-bold mb-0">

                <i class="bi bi-clipboard-data me-2 text-success"></i>

                Product Inventory

            </h5>

        </div>


        <div class="card-body p-0">

            <?php if (empty($products)): ?>

                <!-- EMPTY STATE -->

                <div class="text-center py-5">

                    <i class="bi bi-box display-4 text-muted"></i>

                    <h5 class="mt-3">
                        No Products Found
                    </h5>

                    <p class="text-muted mb-0">

                        Add products to manage their inventory.

                    </p>

                </div>

            <?php else: ?>

                <div class="table-responsive">

                    <table class="table table-hover align-middle mb-0">

                        <thead class="table-light">

                            <tr>

                                <th class="px-3">
                                    Product
                                </th>

                                <th>
                                    Category
                                </th>

                                <th>
                                    Price
                                </th>

                                <th>
                                    Current Stock
                                </th>

                                <th>
                                    Stock Status
                                </th>

                                <th>
                                    Product Status
                                </th>

                                <th class="text-center">
                                    Action
                                </th>

                            </tr>

                        </thead>


                        <tbody>

                        <?php foreach ($products as $product): ?>

                            <?php

                            $stock =
                                (float) $product["stock_quantity"];

                            ?>


                            <tr>


                                <!-- PRODUCT -->

                                <td class="px-3">

                                    <div class="fw-semibold">

                                        <?php
                                        echo htmlspecialchars(
                                            $product["name"]
                                        );
                                        ?>

                                    </div>

                                </td>


                                <!-- CATEGORY -->

                                <td>

                                    <?php
                                    echo htmlspecialchars(
                                        $product["category_name"]
                                        ?? "Uncategorized"
                                    );
                                    ?>

                                </td>


                                <!-- PRICE -->

                                <td>

                                    ₹<?php
                                    echo number_format(
                                        $product["price"],
                                        2
                                    );
                                    ?>

                                    <small class="text-muted">

                                        /

                                        <?php
                                        echo htmlspecialchars(
                                            $product["unit"]
                                        );
                                        ?>

                                    </small>

                                </td>


                                <!-- CURRENT STOCK -->

                                <td>

                                    <strong>

                                        <?php
                                        echo rtrim(
                                            rtrim(
                                                number_format(
                                                    $stock,
                                                    2,
                                                    ".",
                                                    ""
                                                ),
                                                "0"
                                            ),
                                            "."
                                        );
                                        ?>

                                    </strong>

                                    <?php
                                    echo htmlspecialchars(
                                        $product["unit"]
                                    );
                                    ?>

                                </td>


                                <!-- STOCK STATUS -->

                                <td>

                                    <?php if ($stock <= 0): ?>

                                        <span class="badge bg-danger">

                                            <i class="bi bi-x-circle me-1"></i>

                                            Out of Stock

                                        </span>

                                    <?php elseif ($stock <= 5): ?>

                                        <span class="badge bg-warning text-dark">

                                            <i class="bi bi-exclamation-triangle me-1"></i>

                                            Low Stock

                                        </span>

                                    <?php else: ?>

                                        <span class="badge bg-success">

                                            <i class="bi bi-check-circle me-1"></i>

                                            In Stock

                                        </span>

                                    <?php endif; ?>

                                </td>


                                <!-- PRODUCT STATUS -->

                                <td>

                                    <?php if (
                                        $product["status"] === "active"
                                    ): ?>

                                        <span class="badge bg-success">

                                            Active

                                        </span>

                                    <?php else: ?>

                                        <span class="badge bg-secondary">

                                            Inactive

                                        </span>

                                    <?php endif; ?>

                                </td>


                                <!-- ACTION -->

                                <td class="text-center">

                                    <button
                                        type="button"
                                        class="btn btn-outline-success btn-sm"
                                        data-bs-toggle="modal"
                                        data-bs-target="#stockModal<?php echo (int) $product["id"]; ?>"
                                    >

                                        <i class="bi bi-pencil-square me-1"></i>

                                        Update

                                    </button>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                        </tbody>

                    </table>

                </div>

            <?php endif; ?>

        </div>

    </div>


    <!-- =================================================
         STOCK UPDATE MODALS
    ================================================== -->

    <?php foreach ($products as $product): ?>

        <?php

        $stock =
            (float) $product["stock_quantity"];

        ?>


        <div
            class="modal fade"
            id="stockModal<?php echo (int) $product["id"]; ?>"
            tabindex="-1"
            aria-labelledby="stockModalLabel<?php echo (int) $product["id"]; ?>"
            aria-hidden="true"
        >

            <div class="modal-dialog modal-dialog-centered">

                <div class="modal-content">


                    <!-- MODAL HEADER -->

                    <div class="modal-header">

                        <h5
                            class="modal-title"
                            id="stockModalLabel<?php echo (int) $product["id"]; ?>"
                        >

                            <i class="bi bi-boxes text-success me-2"></i>

                            Update Stock

                        </h5>


                        <button
                            type="button"
                            class="btn-close"
                            data-bs-dismiss="modal"
                            aria-label="Close"
                        ></button>

                    </div>


                    <!-- MODAL BODY -->

                    <div class="modal-body">


                        <div class="mb-3">

                            <label class="form-label text-muted">

                                Product

                            </label>

                            <div class="fw-semibold">

                                <?php
                                echo htmlspecialchars(
                                    $product["name"]
                                );
                                ?>

                            </div>

                        </div>


                        <div class="mb-3">

                            <label class="form-label text-muted">

                                Current Stock

                            </label>

                            <div>

                                <span class="badge bg-light text-dark border fs-6">

                                    <?php
                                    echo rtrim(
                                        rtrim(
                                            number_format(
                                                $stock,
                                                2,
                                                ".",
                                                ""
                                            ),
                                            "0"
                                        ),
                                        "."
                                    );
                                    ?>

                                    <?php
                                    echo htmlspecialchars(
                                        $product["unit"]
                                    );
                                    ?>

                                </span>

                            </div>

                        </div>


                        <!-- UPDATE FORM -->

                        <form
                            method="POST"
                            action="inventory.php"
                        >

                            <input
                                type="hidden"
                                name="product_id"
                                value="<?php echo (int) $product["id"]; ?>"
                            >


                            <div class="mb-3">

                                <label class="form-label fw-semibold">

                                    New Stock Quantity

                                </label>


                                <div class="input-group">

                                    <input
                                        type="number"
                                        name="stock_quantity"
                                        class="form-control"
                                        min="0"
                                        step="0.01"
                                        value="<?php echo htmlspecialchars($stock); ?>"
                                        required
                                    >

                                    <span class="input-group-text">

                                        <?php
                                        echo htmlspecialchars(
                                            $product["unit"]
                                        );
                                        ?>

                                    </span>

                                </div>

                            </div>


                            <button
                                type="submit"
                                name="update_stock"
                                value="1"
                                class="btn btn-success w-100"
                            >

                                <i class="bi bi-check-circle me-1"></i>

                                Update Stock

                            </button>

                        </form>

                    </div>


                    <!-- MODAL FOOTER -->

                    <div class="modal-footer">

                        <button
                            type="button"
                            class="btn btn-secondary"
                            data-bs-dismiss="modal"
                        >

                            Close

                        </button>

                    </div>

                </div>

            </div>

        </div>

    <?php endforeach; ?>


</div>


<?php

/* =====================================================
   ADMIN FOOTER
===================================================== */

require_once "includes/admin_footer.php";

?>