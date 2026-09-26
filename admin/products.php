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
   PAGE SETTINGS
===================================================== */

$pageTitle = "Manage Products | ExotiVeg";
$currentPage = "products";

$message = "";
$messageType = "";


/* =====================================================
   DELETE PRODUCT
===================================================== */

if (
    isset($_GET["delete"]) &&
    is_numeric($_GET["delete"])
) {

    $productId = (int) $_GET["delete"];


    $stmt = $conn->prepare("
        DELETE FROM products
        WHERE id = :id
    ");

    $stmt->execute([
        ":id" => $productId
    ]);


    $message = "Product deleted successfully.";
    $messageType = "success";
}


/* =====================================================
   ADD PRODUCT
===================================================== */

if (
    $_SERVER["REQUEST_METHOD"] === "POST" &&
    isset($_POST["add_product"])
) {

    $name = trim($_POST["name"] ?? "");
    $categoryId = (int) ($_POST["category_id"] ?? 0);
    $description = trim($_POST["description"] ?? "");
    $price = trim($_POST["price"] ?? "");
    $unit = trim($_POST["unit"] ?? "");
    $stockQuantity = trim($_POST["stock_quantity"] ?? "");
    $origin = trim($_POST["origin"] ?? "");
    $shelfLife = trim($_POST["shelf_life"] ?? "");
    $status = $_POST["status"] ?? "active";


    /* -------------------------
       VALIDATION
    ------------------------- */

    if (
        $name === "" ||
        $categoryId <= 0 ||
        $price === "" ||
        $unit === "" ||
        $stockQuantity === ""
    ) {

        $message = "Please fill in all required fields.";
        $messageType = "danger";

    } elseif (
        !is_numeric($price) ||
        (float) $price < 0
    ) {

        $message = "Please enter a valid price.";
        $messageType = "danger";

    } elseif (
        !is_numeric($stockQuantity) ||
        (float) $stockQuantity < 0
    ) {

        $message = "Please enter a valid stock quantity.";
        $messageType = "danger";

    } elseif (
        !in_array(
            $status,
            ["active", "inactive"],
            true
        )
    ) {

        $message = "Invalid product status.";
        $messageType = "danger";

    } else {


        /* -------------------------
           IMAGE UPLOAD
        ------------------------- */

        $imageName = null;


        if (
            isset($_FILES["image"]) &&
            $_FILES["image"]["error"] !== UPLOAD_ERR_NO_FILE
        ) {

            if (
                $_FILES["image"]["error"] !== UPLOAD_ERR_OK
            ) {

                $message = "Image upload failed.";
                $messageType = "danger";

            } else {

                $allowedExtensions = [
                    "jpg",
                    "jpeg",
                    "png",
                    "webp"
                ];


                $originalName = $_FILES["image"]["name"];

                $extension = strtolower(
                    pathinfo(
                        $originalName,
                        PATHINFO_EXTENSION
                    )
                );


                if (
                    !in_array(
                        $extension,
                        $allowedExtensions,
                        true
                    )
                ) {

                    $message = "Only JPG, JPEG, PNG and WEBP images are allowed.";
                    $messageType = "danger";

                } else {

                    $safeName = preg_replace(
                        "/[^A-Za-z0-9._-]/",
                        "_",
                        $originalName
                    );


                    $imageName =
                        time() .
                        "_" .
                        $safeName;


                    $uploadPath =
                        "../images/" .
                        $imageName;


                    if (
                        !move_uploaded_file(
                            $_FILES["image"]["tmp_name"],
                            $uploadPath
                        )
                    ) {

                        $message = "Unable to save uploaded image.";
                        $messageType = "danger";

                        $imageName = null;
                    }
                }
            }
        }


        /* -------------------------
           INSERT PRODUCT
        ------------------------- */

        if ($message === "") {

            $stmt = $conn->prepare("
                INSERT INTO products (
                    category_id,
                    name,
                    description,
                    price,
                    unit,
                    stock_quantity,
                    origin,
                    shelf_life,
                    image,
                    status
                )
                VALUES (
                    :category_id,
                    :name,
                    :description,
                    :price,
                    :unit,
                    :stock_quantity,
                    :origin,
                    :shelf_life,
                    :image,
                    :status
                )
            ");


            $stmt->execute([

                ":category_id" => $categoryId,

                ":name" => $name,

                ":description" => $description,

                ":price" => (float) $price,

                ":unit" => $unit,

                ":stock_quantity" => (float) $stockQuantity,

                ":origin" => $origin,

                ":shelf_life" => $shelfLife,

                ":image" => $imageName,

                ":status" => $status

            ]);


            $message = "Product added successfully.";
            $messageType = "success";
        }
    }
}


/* =====================================================
   FETCH CATEGORIES
===================================================== */

$stmt = $conn->prepare("
    SELECT id, name
    FROM categories
    ORDER BY name ASC
");

$stmt->execute();

$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);


/* =====================================================
   FETCH PRODUCTS
===================================================== */

$stmt = $conn->prepare("
    SELECT
        products.*,
        categories.name AS category_name
    FROM products
    LEFT JOIN categories
        ON products.category_id = categories.id
    ORDER BY products.id DESC
");

$stmt->execute();

$products = $stmt->fetchAll(PDO::FETCH_ASSOC);


/* =====================================================
   INCLUDE REUSABLE ADMIN HEADER
===================================================== */

require_once "includes/admin_header.php";

?>


<div class="container py-5">


    <!-- =================================================
         PAGE HEADER
    ================================================== -->

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h2 class="fw-bold mb-1">

                <i class="bi bi-box-seam me-2 text-success"></i>

                Product Management

            </h2>

            <p class="text-muted mb-0">

                Add and manage ExotiVeg products.

            </p>

        </div>


        <button
            type="button"
            class="btn btn-success"
            data-bs-toggle="modal"
            data-bs-target="#addProductModal"
        >

            <i class="bi bi-plus-circle me-1"></i>

            Add Product

        </button>

    </div>


    <!-- =================================================
         MESSAGE
    ================================================== -->

    <?php if ($message !== ""): ?>

        <div
            class="alert alert-<?php echo $messageType; ?> alert-dismissible fade show"
            role="alert"
        >

            <?php
            echo htmlspecialchars($message);
            ?>

            <button
                type="button"
                class="btn-close"
                data-bs-dismiss="alert"
            ></button>

        </div>

    <?php endif; ?>


    <!-- =================================================
         PRODUCT TABLE
    ================================================== -->

    <div class="card border-0 shadow-sm">

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-hover align-middle">


                    <thead class="table-success">

                        <tr>

                            <th>
                                Image
                            </th>

                            <th>
                                Product
                            </th>

                            <th>
                                Category
                            </th>

                            <th>
                                Price
                            </th>

                            <th>
                                Stock
                            </th>

                            <th>
                                Status
                            </th>

                            <th class="text-center">
                                Action
                            </th>

                        </tr>

                    </thead>


                    <tbody>


                    <?php if (count($products) > 0): ?>


                        <?php foreach ($products as $product): ?>


                            <tr>


                                <!-- IMAGE -->

                                <td>

                                    <?php if (
                                        !empty($product["image"]) &&
                                        file_exists(
                                            "../images/" .
                                            $product["image"]
                                        )
                                    ): ?>

                                        <img
                                            src="../images/<?php echo htmlspecialchars($product["image"]); ?>"
                                            alt="<?php echo htmlspecialchars($product["name"]); ?>"
                                            width="65"
                                            height="65"
                                            class="rounded"
                                            style="object-fit: cover;"
                                        >

                                    <?php else: ?>

                                        <div
                                            class="bg-light rounded d-flex align-items-center justify-content-center"
                                            style="width:65px;height:65px;"
                                        >

                                            <i
                                                class="bi bi-image text-muted fs-4"
                                            ></i>

                                        </div>

                                    <?php endif; ?>

                                </td>


                                <!-- PRODUCT -->

                                <td>

                                    <strong>

                                        <?php

                                        echo htmlspecialchars(
                                            $product["name"]
                                        );

                                        ?>

                                    </strong>


                                    <?php if (
                                        !empty(
                                            $product["origin"]
                                        )
                                    ): ?>

                                        <br>

                                        <small class="text-muted">

                                            Origin:

                                            <?php

                                            echo htmlspecialchars(
                                                $product["origin"]
                                            );

                                            ?>

                                        </small>

                                    <?php endif; ?>

                                </td>


                                <!-- CATEGORY -->

                                <td>

                                    <?php

                                    echo htmlspecialchars(
                                        $product["category_name"]
                                    );

                                    ?>

                                </td>


                                <!-- PRICE -->

                                <td>

                                    ₹<?php

                                    echo number_format(
                                        (float) $product["price"],
                                        2
                                    );

                                    ?>

                                    /

                                    <?php

                                    echo htmlspecialchars(
                                        $product["unit"]
                                    );

                                    ?>

                                </td>


                                <!-- STOCK -->

                                <td>

                                    <?php

                                    echo htmlspecialchars(
                                        $product["stock_quantity"]
                                    );

                                    ?>

                                    <?php

                                    echo htmlspecialchars(
                                        $product["unit"]
                                    );

                                    ?>

                                </td>


                                <!-- STATUS -->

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

                                    <a
                                        href="products.php?delete=<?php echo $product["id"]; ?>"
                                        class="btn btn-outline-danger btn-sm"
                                        onclick="return confirm('Are you sure you want to delete this product?');"
                                    >

                                        <i class="bi bi-trash me-1"></i>

                                        Delete

                                    </a>

                                </td>

                            </tr>


                        <?php endforeach; ?>


                    <?php else: ?>


                        <tr>

                            <td
                                colspan="7"
                                class="text-center py-5"
                            >

                                <i
                                    class="bi bi-box-seam fs-1 text-muted"
                                ></i>


                                <h5 class="mt-3">

                                    No Products Found

                                </h5>


                                <p class="text-muted">

                                    Add your first product to get started.

                                </p>

                            </td>

                        </tr>


                    <?php endif; ?>


                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>


<!-- =====================================================
     ADD PRODUCT MODAL
===================================================== -->

<div
    class="modal fade"
    id="addProductModal"
    tabindex="-1"
    aria-hidden="true"
>

    <div class="modal-dialog modal-lg">

        <div class="modal-content">


            <div class="modal-header">

                <h5 class="modal-title">

                    <i class="bi bi-plus-circle me-2"></i>

                    Add New Product

                </h5>


                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="modal"
                ></button>

            </div>


            <form
                method="POST"
                action="products.php"
                enctype="multipart/form-data"
            >


                <div class="modal-body">


                    <div class="row g-3">


                        <!-- PRODUCT NAME -->

                        <div class="col-md-6">

                            <label class="form-label">

                                Product Name
                                <span class="text-danger">*</span>

                            </label>


                            <input
                                type="text"
                                name="name"
                                class="form-control"
                                placeholder="e.g. Dragon Fruit"
                                required
                            >

                        </div>


                        <!-- CATEGORY -->

                        <div class="col-md-6">

                            <label class="form-label">

                                Category
                                <span class="text-danger">*</span>

                            </label>


                            <select
                                name="category_id"
                                class="form-select"
                                required
                            >

                                <option value="">

                                    Select Category

                                </option>


                                <?php foreach (
                                    $categories
                                    as $category
                                ): ?>

                                    <option
                                        value="<?php echo $category["id"]; ?>"
                                    >

                                        <?php

                                        echo htmlspecialchars(
                                            $category["name"]
                                        );

                                        ?>

                                    </option>

                                <?php endforeach; ?>


                            </select>

                        </div>


                        <!-- DESCRIPTION -->

                        <div class="col-12">

                            <label class="form-label">

                                Description

                            </label>


                            <textarea
                                name="description"
                                class="form-control"
                                rows="3"
                                placeholder="Enter product description"
                            ></textarea>

                        </div>


                        <!-- PRICE -->

                        <div class="col-md-4">

                            <label class="form-label">

                                Price
                                <span class="text-danger">*</span>

                            </label>


                            <input
                                type="number"
                                name="price"
                                class="form-control"
                                min="0"
                                step="0.01"
                                placeholder="180"
                                required
                            >

                        </div>


                        <!-- UNIT -->

                        <div class="col-md-4">

                            <label class="form-label">

                                Unit
                                <span class="text-danger">*</span>

                            </label>


                            <select
                                name="unit"
                                class="form-select"
                                required
                            >

                                <option value="kg">
                                    kg
                                </option>

                                <option value="gram">
                                    gram
                                </option>

                                <option value="piece">
                                    piece
                                </option>

                                <option value="pack">
                                    pack
                                </option>

                            </select>

                        </div>


                        <!-- STOCK -->

                        <div class="col-md-4">

                            <label class="form-label">

                                Stock Quantity
                                <span class="text-danger">*</span>

                            </label>


                            <input
                                type="number"
                                name="stock_quantity"
                                class="form-control"
                                min="0"
                                step="0.01"
                                placeholder="20"
                                required
                            >

                        </div>


                        <!-- ORIGIN -->

                        <div class="col-md-6">

                            <label class="form-label">

                                Origin

                            </label>


                            <input
                                type="text"
                                name="origin"
                                class="form-control"
                                placeholder="Maharashtra"
                            >

                        </div>


                        <!-- SHELF LIFE -->

                        <div class="col-md-6">

                            <label class="form-label">

                                Shelf Life

                            </label>


                            <input
                                type="text"
                                name="shelf_life"
                                class="form-control"
                                placeholder="5-7 Days"
                            >

                        </div>


                        <!-- IMAGE -->

                        <div class="col-md-8">

                            <label class="form-label">

                                Product Image

                            </label>


                            <input
                                type="file"
                                name="image"
                                class="form-control"
                                accept=".jpg,.jpeg,.png,.webp"
                            >

                            <small class="text-muted">

                                JPG, JPEG, PNG or WEBP

                            </small>

                        </div>


                        <!-- STATUS -->

                        <div class="col-md-4">

                            <label class="form-label">

                                Status

                            </label>


                            <select
                                name="status"
                                class="form-select"
                            >

                                <option value="active">
                                    Active
                                </option>

                                <option value="inactive">
                                    Inactive
                                </option>

                            </select>

                        </div>


                    </div>

                </div>


                <!-- MODAL FOOTER -->

                <div class="modal-footer">

                    <button
                        type="button"
                        class="btn btn-secondary"
                        data-bs-dismiss="modal"
                    >

                        Cancel

                    </button>


                    <button
                        type="submit"
                        name="add_product"
                        class="btn btn-success"
                    >

                        <i class="bi bi-plus-circle me-1"></i>

                        Add Product

                    </button>

                </div>


            </form>

        </div>

    </div>

</div>


<?php

/* =====================================================
   INCLUDE REUSABLE ADMIN FOOTER
===================================================== */

require_once "includes/admin_footer.php";

?>