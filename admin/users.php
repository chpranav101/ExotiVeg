<?php

session_start();

require_once "../includes/db.php";


/* =====================================================
   PAGE SETTINGS
===================================================== */

$pageTitle = "Manage Users | ExotiVeg";
$currentPage = "users";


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
   CURRENT ADMIN ID
===================================================== */

$currentAdminId = (int) $_SESSION["user_id"];


/* =====================================================
   UPDATE USER ROLE
===================================================== */

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if (isset($_POST["update_role"])) {

        $userId = (int) ($_POST["user_id"] ?? 0);
        $newRole = trim($_POST["role"] ?? "");


        $allowedRoles = [
            "customer",
            "admin"
        ];


        /*
         * Prevent changing your own role.
         */

        if ($userId === $currentAdminId) {

            header("Location: users.php?error=self_role");
            exit;
        }


        if (
            $userId > 0 &&
            in_array($newRole, $allowedRoles, true)
        ) {

            $stmt = $conn->prepare("
                UPDATE users
                SET role = :role
                WHERE id = :id
            ");

            $stmt->execute([
                ":role" => $newRole,
                ":id" => $userId
            ]);

            header("Location: users.php?updated=1");
            exit;
        }


        header("Location: users.php?error=invalid_role");
        exit;
    }


    /* =================================================
       DELETE USER
    ================================================== */

    if (isset($_POST["delete_user"])) {

        $userId = (int) ($_POST["user_id"] ?? 0);


        /*
         * Prevent deleting your own account.
         */

        if ($userId === $currentAdminId) {

            header("Location: users.php?error=self_delete");
            exit;
        }


        if ($userId > 0) {

            $stmt = $conn->prepare("
                DELETE FROM users
                WHERE id = :id
            ");

            $stmt->execute([
                ":id" => $userId
            ]);

            header("Location: users.php?deleted=1");
            exit;
        }
    }
}


/* =====================================================
   FETCH USERS
===================================================== */

$stmt = $conn->prepare("
    SELECT
        id,
        name,
        email,
        phone,
        role,
        created_at
    FROM users
    ORDER BY created_at DESC
");

$stmt->execute();

$users = $stmt->fetchAll(PDO::FETCH_ASSOC);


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

                <i class="bi bi-people text-success me-2"></i>

                Manage Users

            </h2>

            <p class="text-muted mb-0">

                Manage customer and administrator accounts.

            </p>

        </div>


        <div class="mt-3 mt-md-0">

            <span class="badge bg-success fs-6">

                <?php echo count($users); ?>

                Users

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

            User role updated successfully.

            <button
                type="button"
                class="btn-close"
                data-bs-dismiss="alert"
            ></button>

        </div>

    <?php endif; ?>


    <?php if (isset($_GET["deleted"])): ?>

        <div
            class="alert alert-success alert-dismissible fade show"
            role="alert"
        >

            <i class="bi bi-check-circle me-2"></i>

            User deleted successfully.

            <button
                type="button"
                class="btn-close"
                data-bs-dismiss="alert"
            ></button>

        </div>

    <?php endif; ?>


    <!-- =================================================
         ERROR MESSAGES
    ================================================== -->

    <?php if (isset($_GET["error"])): ?>

        <div
            class="alert alert-danger alert-dismissible fade show"
            role="alert"
        >

            <?php if ($_GET["error"] === "self_role"): ?>

                <i class="bi bi-exclamation-triangle me-2"></i>

                You cannot change your own administrator role.

            <?php elseif ($_GET["error"] === "self_delete"): ?>

                <i class="bi bi-exclamation-triangle me-2"></i>

                You cannot delete your own administrator account.

            <?php else: ?>

                <i class="bi bi-exclamation-triangle me-2"></i>

                Invalid user operation.

            <?php endif; ?>


            <button
                type="button"
                class="btn-close"
                data-bs-dismiss="alert"
            ></button>

        </div>

    <?php endif; ?>


    <!-- =================================================
         USERS TABLE
    ================================================== -->

    <div class="card border-0 shadow-sm">

        <div class="card-body p-0">

            <?php if (empty($users)): ?>

                <!-- EMPTY STATE -->

                <div class="text-center py-5">

                    <i class="bi bi-people display-4 text-muted"></i>

                    <h5 class="mt-3">
                        No Users Found
                    </h5>

                    <p class="text-muted mb-0">
                        Registered users will appear here.
                    </p>

                </div>

            <?php else: ?>

                <div class="table-responsive">

                    <table class="table table-hover align-middle mb-0">

                        <thead class="table-light">

                            <tr>

                                <th class="px-3">
                                    ID
                                </th>

                                <th>
                                    User
                                </th>

                                <th>
                                    Email
                                </th>

                                <th>
                                    Phone
                                </th>

                                <th>
                                    Role
                                </th>

                                <th>
                                    Registered
                                </th>

                                <th class="text-center">
                                    Actions
                                </th>

                            </tr>

                        </thead>


                        <tbody>

                        <?php foreach ($users as $user): ?>

                            <tr>

                                <!-- ID -->

                                <td class="px-3">

                                    <strong>
                                        #<?php echo (int) $user["id"]; ?>
                                    </strong>

                                </td>


                                <!-- USER -->

                                <td>

                                    <div class="d-flex align-items-center">

                                        <div
                                            class="rounded-circle bg-success text-white d-flex align-items-center justify-content-center me-2"
                                            style="width: 40px; height: 40px;"
                                        >

                                            <i class="bi bi-person"></i>

                                        </div>


                                        <div>

                                            <div class="fw-semibold">

                                                <?php
                                                echo htmlspecialchars(
                                                    $user["name"]
                                                );
                                                ?>

                                                <?php if (
                                                    (int) $user["id"] ===
                                                    $currentAdminId
                                                ): ?>

                                                    <span class="badge bg-dark ms-1">
                                                        You
                                                    </span>

                                                <?php endif; ?>

                                            </div>

                                        </div>

                                    </div>

                                </td>


                                <!-- EMAIL -->

                                <td>

                                    <?php
                                    echo htmlspecialchars(
                                        $user["email"]
                                    );
                                    ?>

                                </td>


                                <!-- PHONE -->

                                <td>

                                    <?php

                                    if (
                                        !empty($user["phone"])
                                    ) {

                                        echo htmlspecialchars(
                                            $user["phone"]
                                        );

                                    } else {

                                        echo '<span class="text-muted">Not provided</span>';

                                    }

                                    ?>

                                </td>


                                <!-- ROLE -->

                                <td>

                                    <?php if ($user["role"] === "admin"): ?>

                                        <span class="badge bg-success">

                                            <i class="bi bi-shield-check me-1"></i>

                                            Admin

                                        </span>

                                    <?php else: ?>

                                        <span class="badge bg-secondary">

                                            <i class="bi bi-person me-1"></i>

                                            Customer

                                        </span>

                                    <?php endif; ?>

                                </td>


                                <!-- REGISTERED DATE -->

                                <td>

                                    <?php
                                    echo date(
                                        "d M Y",
                                        strtotime($user["created_at"])
                                    );
                                    ?>

                                    <br>

                                    <small class="text-muted">

                                        <?php
                                        echo date(
                                            "h:i A",
                                            strtotime($user["created_at"])
                                        );
                                        ?>

                                    </small>

                                </td>


                                <!-- ACTIONS -->

                                <td class="text-center">

                                    <?php if (
                                        (int) $user["id"] ===
                                        $currentAdminId
                                    ): ?>

                                        <span class="text-muted">

                                            Current Account

                                        </span>

                                    <?php else: ?>

                                        <button
                                            type="button"
                                            class="btn btn-outline-success btn-sm"
                                            data-bs-toggle="modal"
                                            data-bs-target="#roleModal<?php echo (int) $user["id"]; ?>"
                                        >

                                            <i class="bi bi-person-gear"></i>

                                        </button>


                                        <button
                                            type="button"
                                            class="btn btn-outline-danger btn-sm"
                                            data-bs-toggle="modal"
                                            data-bs-target="#deleteModal<?php echo (int) $user["id"]; ?>"
                                        >

                                            <i class="bi bi-trash"></i>

                                        </button>

                                    <?php endif; ?>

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
         ROLE UPDATE MODALS
    ================================================== -->

    <?php foreach ($users as $user): ?>

        <?php if (
            (int) $user["id"] !== $currentAdminId
        ): ?>

            <div
                class="modal fade"
                id="roleModal<?php echo (int) $user["id"]; ?>"
                tabindex="-1"
                aria-hidden="true"
            >

                <div class="modal-dialog modal-dialog-centered">

                    <div class="modal-content">


                        <!-- MODAL HEADER -->

                        <div class="modal-header">

                            <h5 class="modal-title">

                                <i class="bi bi-person-gear text-success me-2"></i>

                                Change User Role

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

                            <p class="mb-3">

                                Change the role for:

                                <strong>

                                    <?php
                                    echo htmlspecialchars(
                                        $user["name"]
                                    );
                                    ?>

                                </strong>

                            </p>


                            <form
                                method="POST"
                                action="users.php"
                            >

                                <input
                                    type="hidden"
                                    name="user_id"
                                    value="<?php echo (int) $user["id"]; ?>"
                                >


                                <div class="mb-3">

                                    <label class="form-label fw-semibold">

                                        User Role

                                    </label>


                                    <select
                                        name="role"
                                        class="form-select"
                                        required
                                    >

                                        <option
                                            value="customer"
                                            <?php
                                            echo $user["role"] === "customer"
                                                ? "selected"
                                                : "";
                                            ?>
                                        >

                                            Customer

                                        </option>


                                        <option
                                            value="admin"
                                            <?php
                                            echo $user["role"] === "admin"
                                                ? "selected"
                                                : "";
                                            ?>
                                        >

                                            Admin

                                        </option>

                                    </select>

                                </div>


                                <button
                                    type="submit"
                                    name="update_role"
                                    value="1"
                                    class="btn btn-success w-100"
                                >

                                    <i class="bi bi-check-circle me-1"></i>

                                    Update Role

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


            <!-- =================================================
                 DELETE USER MODAL
            ================================================== -->

            <div
                class="modal fade"
                id="deleteModal<?php echo (int) $user["id"]; ?>"
                tabindex="-1"
                aria-hidden="true"
            >

                <div class="modal-dialog modal-dialog-centered">

                    <div class="modal-content">


                        <!-- MODAL HEADER -->

                        <div class="modal-header">

                            <h5 class="modal-title text-danger">

                                <i class="bi bi-trash me-2"></i>

                                Delete User

                            </h5>

                            <button
                                type="button"
                                class="btn-close"
                                data-bs-dismiss="modal"
                                aria-label="Close"
                            ></button>

                        </div>


                        <!-- MODAL BODY -->

                        <div class="modal-body text-center">

                            <i
                                class="bi bi-exclamation-triangle text-warning"
                                style="font-size: 50px;"
                            ></i>


                            <h5 class="mt-3">

                                Are you sure?

                            </h5>


                            <p class="text-muted">

                                You are about to delete:

                                <strong>

                                    <?php
                                    echo htmlspecialchars(
                                        $user["name"]
                                    );
                                    ?>

                                </strong>

                            </p>


                            <p class="text-danger small mb-0">

                                This action cannot be undone.

                            </p>

                        </div>


                        <!-- MODAL FOOTER -->

                        <div class="modal-footer justify-content-center">

                            <button
                                type="button"
                                class="btn btn-secondary"
                                data-bs-dismiss="modal"
                            >

                                Cancel

                            </button>


                            <form
                                method="POST"
                                action="users.php"
                            >

                                <input
                                    type="hidden"
                                    name="user_id"
                                    value="<?php echo (int) $user["id"]; ?>"
                                >


                                <button
                                    type="submit"
                                    name="delete_user"
                                    value="1"
                                    class="btn btn-danger"
                                >

                                    <i class="bi bi-trash me-1"></i>

                                    Delete User

                                </button>

                            </form>

                        </div>

                    </div>

                </div>

            </div>

        <?php endif; ?>

    <?php endforeach; ?>


</div>


<?php

/* =====================================================
   ADMIN FOOTER
===================================================== */

require_once "includes/admin_footer.php";

?>