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

$pageTitle = "Manage Categories | ExotiVeg";
$currentPage = "categories";

$message = "";
$messageType = "";


/* =====================================================
   ADD CATEGORY
===================================================== */

if (
    $_SERVER["REQUEST_METHOD"] === "POST" &&
    isset($_POST["add_category"])
) {

    $name = trim($_POST["name"] ?? "");
    $description = trim($_POST["description"] ?? "");


    if ($name === "") {

        $message = "Category name is required.";
        $messageType = "danger";

    } else {

        /* Check duplicate category */

        $stmt = $conn->prepare("
            SELECT COUNT(*)
            FROM categories
            WHERE name = :name
        ");

        $stmt->execute([
            ":name" => $name
        ]);

        $exists = (int) $stmt->fetchColumn();


        if ($exists > 0) {

            $message = "A category with this name already exists.";
            $messageType = "danger";

        } else {

            $stmt = $conn->prepare("
                INSERT INTO categories (
                    name,
                    description
                )
                VALUES (
                    :name,
                    :description
                )
            ");

            $stmt->execute([
                ":name" => $name,
                ":description" => $description
            ]);


            $message = "Category added successfully.";
            $messageType = "success";
        }
    }
}


/* =====================================================
   UPDATE CATEGORY
===================================================== */

if (
    $_SERVER["REQUEST_METHOD"] === "POST" &&
    isset($_POST["update_category"])
) {

    $categoryId = (int) ($_POST["category_id"] ?? 0);
    $name = trim($_POST["name"] ?? "");
    $description = trim($_POST["description"] ?? "");


    if (
        $categoryId <= 0 ||
        $name === ""
    ) {

        $message = "Please provide valid category details.";
        $messageType = "danger";

    } else {

        /* Check duplicate name excluding current category */

        $stmt = $conn->prepare("
            SELECT COUNT(*)
            FROM categories
            WHERE name = :name
            AND id != :id
        ");

        $stmt->execute([
            ":name" => $name,
            ":id" => $categoryId
        ]);

        $exists = (int) $stmt->fetchColumn();


        if ($exists > 0) {

            $message = "Another category with this name already exists.";
            $messageType = "danger";

        } else {

            $stmt = $conn->prepare("
                UPDATE categories
                SET
                    name = :name,
                    description = :description
                WHERE id = :id
            ");

            $stmt->execute([
                ":name" => $name,
                ":description" => $description,
                ":id" => $categoryId
            ]);


            $message = "Category updated successfully.";
            $messageType = "success";
        }
    }
}


/* =====================================================
   DELETE CATEGORY
===================================================== */

if (
    isset($_GET["delete"]) &&
    is_numeric($_GET["delete"])
) {

    $categoryId = (int) $_GET["delete"];


    /* Check whether products use this category */

    $stmt = $conn->prepare("
        SELECT COUNT(*)
        FROM products
        WHERE category_id = :category_id
    ");

    $stmt->execute([
        ":category_id" => $categoryId
    ]);

    $productCount = (int) $stmt->fetchColumn();


    if ($productCount > 0) {

        $message =
            "This category cannot be deleted because " .
            $productCount .
            " product(s) are using it.";

        $messageType = "danger";

    } else {

        $stmt = $conn->prepare("
            DELETE FROM categories
            WHERE id = :id
        ");

        $stmt->execute([
            ":id" => $categoryId
        ]);


        $message = "Category deleted successfully.";
        $messageType = "success";
    }
}


/* =====================================================
   FETCH CATEGORIES
===================================================== */

$stmt = $conn->prepare("
    SELECT
        categories.id,
        categories.name,
        categories.description,
        COUNT(products.id) AS product_count
    FROM categories
    LEFT JOIN products
        ON categories.id = products.category_id
    GROUP BY
        categories.id,
        categories.name,
        categories.description
    ORDER BY categories.id ASC
");

$stmt->execute();

$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);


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

                <i class="bi bi-grid me-2 text-success"></i>

                Category Management

            </h2>


            <p class="text-muted mb-0">

                Create and organize ExotiVeg product categories.

            </p>

        </div>


        <button
            type="button"
            class="btn btn-success"
            data-bs-toggle="modal"
            data-bs-target="#addCategoryModal"
        >

            <i class="bi bi-plus-circle me-1"></i>

            Add Category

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
         CATEGORY TABLE
    ================================================== -->

    <div class="card border-0 shadow-sm">

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-hover align-middle">


                    <thead class="table-success">

                        <tr>

                            <th>
                                ID
                            </th>

                            <th>
                                Category Name
                            </th>

                            <th>
                                Description
                            </th>

                            <th>
                                Products
                            </th>

                            <th class="text-center">
                                Actions
                            </th>

                        </tr>

                    </thead>


                    <tbody>


                    <?php if (count($categories) > 0): ?>


                        <?php foreach ($categories as $category): ?>


                            <tr>


                                <!-- ID -->

                                <td>

                                    <strong>

                                        #<?php
                                        echo $category["id"];
                                        ?>

                                    </strong>

                                </td>


                                <!-- NAME -->

                                <td>

                                    <strong>

                                        <?php

                                        echo htmlspecialchars(
                                            $category["name"]
                                        );

                                        ?>

                                    </strong>

                                </td>


                                <!-- DESCRIPTION -->

                                <td>

                                    <?php if (
                                        !empty(
                                            $category["description"]
                                        )
                                    ): ?>

                                        <?php

                                        echo htmlspecialchars(
                                            $category["description"]
                                        );

                                        ?>

                                    <?php else: ?>

                                        <span class="text-muted">

                                            No description

                                        </span>

                                    <?php endif; ?>

                                </td>


                                <!-- PRODUCT COUNT -->

                                <td>

                                    <span class="badge bg-primary">

                                        <?php

                                        echo $category["product_count"];

                                        ?>

                                    </span>

                                </td>


                                <!-- ACTIONS -->

                                <td class="text-center">


                                    <!-- EDIT -->

                                    <button
                                        type="button"
                                        class="btn btn-outline-primary btn-sm me-1"
                                        data-bs-toggle="modal"
                                        data-bs-target="#editCategoryModal<?php echo $category["id"]; ?>"
                                    >

                                        <i class="bi bi-pencil-square"></i>

                                        Edit

                                    </button>


                                    <!-- DELETE -->

                                    <?php if (
                                        (int) $category["product_count"] === 0
                                    ): ?>

                                        <a
                                            href="categories.php?delete=<?php echo $category["id"]; ?>"
                                            class="btn btn-outline-danger btn-sm"
                                            onclick="return confirm('Are you sure you want to delete this category?');"
                                        >

                                            <i class="bi bi-trash"></i>

                                            Delete

                                        </a>

                                    <?php else: ?>

                                        <button
                                            type="button"
                                            class="btn btn-outline-secondary btn-sm"
                                            disabled
                                            title="Cannot delete category while products are using it"
                                        >

                                            <i class="bi bi-lock"></i>

                                            Delete

                                        </button>

                                    <?php endif; ?>


                                </td>

                            </tr>


                            <!-- =================================================
                                 EDIT CATEGORY MODAL
                            ================================================== -->

                            <div
                                class="modal fade"
                                id="editCategoryModal<?php echo $category["id"]; ?>"
                                tabindex="-1"
                                aria-hidden="true"
                            >

                                <div class="modal-dialog">

                                    <div class="modal-content">


                                        <div class="modal-header">

                                            <h5 class="modal-title">

                                                <i
                                                    class="bi bi-pencil-square me-2"
                                                ></i>

                                                Edit Category

                                            </h5>


                                            <button
                                                type="button"
                                                class="btn-close"
                                                data-bs-dismiss="modal"
                                            ></button>

                                        </div>


                                        <form
                                            method="POST"
                                            action="categories.php"
                                        >


                                            <div class="modal-body">


                                                <input
                                                    type="hidden"
                                                    name="category_id"
                                                    value="<?php echo $category["id"]; ?>"
                                                >


                                                <div class="mb-3">

                                                    <label class="form-label">

                                                        Category Name

                                                    </label>


                                                    <input
                                                        type="text"
                                                        name="name"
                                                        class="form-control"
                                                        value="<?php echo htmlspecialchars($category["name"]); ?>"
                                                        required
                                                    >

                                                </div>


                                                <div class="mb-3">

                                                    <label class="form-label">

                                                        Description

                                                    </label>


                                                    <textarea
                                                        name="description"
                                                        class="form-control"
                                                        rows="4"
                                                    ><?php echo htmlspecialchars($category["description"] ?? ""); ?></textarea>

                                                </div>


                                            </div>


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
                                                    name="update_category"
                                                    class="btn btn-success"
                                                >

                                                    <i
                                                        class="bi bi-check-circle me-1"
                                                    ></i>

                                                    Update Category

                                                </button>

                                            </div>


                                        </form>

                                    </div>

                                </div>

                            </div>


                        <?php endforeach; ?>


                    <?php else: ?>


                        <tr>

                            <td
                                colspan="5"
                                class="text-center py-5"
                            >

                                <i
                                    class="bi bi-grid fs-1 text-muted"
                                ></i>


                                <h5 class="mt-3">

                                    No Categories Found

                                </h5>


                                <p class="text-muted">

                                    Add your first category to get started.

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
     ADD CATEGORY MODAL
===================================================== -->

<div
    class="modal fade"
    id="addCategoryModal"
    tabindex="-1"
    aria-hidden="true"
>

    <div class="modal-dialog">

        <div class="modal-content">


            <div class="modal-header">

                <h5 class="modal-title">

                    <i class="bi bi-plus-circle me-2"></i>

                    Add New Category

                </h5>


                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="modal"
                ></button>

            </div>


            <form
                method="POST"
                action="categories.php"
            >


                <div class="modal-body">


                    <div class="mb-3">

                        <label class="form-label">

                            Category Name

                            <span class="text-danger">*</span>

                        </label>


                        <input
                            type="text"
                            name="name"
                            class="form-control"
                            placeholder="e.g. Exotic Fruits"
                            required
                        >

                    </div>


                    <div class="mb-3">

                        <label class="form-label">

                            Description

                        </label>


                        <textarea
                            name="description"
                            class="form-control"
                            rows="4"
                            placeholder="Enter category description"
                        ></textarea>

                    </div>


                </div>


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
                        name="add_category"
                        class="btn btn-success"
                    >

                        <i class="bi bi-plus-circle me-1"></i>

                        Add Category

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