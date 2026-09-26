<?php

session_start();

require_once "includes/db.php";

$pageTitle = "My Profile | ExotiVeg";
$currentPage = "profile";

$error = "";
$success = "";


/*
|--------------------------------------------------------------------------
| Check Login
|--------------------------------------------------------------------------
*/

if (!isset($_SESSION['user_id'])) {

    header("Location: login.php");
    exit;

}

$userId = $_SESSION['user_id'];


/*
|--------------------------------------------------------------------------
| Handle Profile Update
|--------------------------------------------------------------------------
*/

if (
    $_SERVER["REQUEST_METHOD"] === "POST"
    && isset($_POST["update_profile"])
) {

    $name = trim($_POST["name"] ?? "");
    $phone = trim($_POST["phone"] ?? "");


    if ($name === "") {

        $error = "Name cannot be empty.";

    } else {

        $stmt = $conn->prepare("
            UPDATE users
            SET
                name = :name,
                phone = :phone
            WHERE id = :id
        ");

        $stmt->execute([
            ":name" => $name,
            ":phone" => $phone,
            ":id" => $userId
        ]);


        /*
        |--------------------------------------------------------------------------
        | Update Session Name
        |--------------------------------------------------------------------------
        */

        $_SESSION["user_name"] = $name;

        $success = "Profile updated successfully.";

    }

}


/*
|--------------------------------------------------------------------------
| Handle Password Change
|--------------------------------------------------------------------------
*/

if (
    $_SERVER["REQUEST_METHOD"] === "POST"
    && isset($_POST["change_password"])
) {

    $currentPassword = $_POST["current_password"] ?? "";
    $newPassword = $_POST["new_password"] ?? "";
    $confirmPassword = $_POST["confirm_password"] ?? "";


    /*
    |--------------------------------------------------------------------------
    | Get Current Password
    |--------------------------------------------------------------------------
    */

    $stmt = $conn->prepare("
        SELECT password
        FROM users
        WHERE id = :id
        LIMIT 1
    ");

    $stmt->execute([
        ":id" => $userId
    ]);

    $account = $stmt->fetch(PDO::FETCH_ASSOC);


    if (!$account) {

        $error = "User account not found.";

    } elseif ($currentPassword === "") {

        $error = "Please enter your current password.";

    } elseif (
        !password_verify(
            $currentPassword,
            $account["password"]
        )
    ) {

        $error = "Current password is incorrect.";

    } elseif (strlen($newPassword) < 6) {

        $error = "New password must contain at least 6 characters.";

    } elseif ($newPassword !== $confirmPassword) {

        $error = "New passwords do not match.";

    } else {


        /*
        |--------------------------------------------------------------------------
        | Hash New Password
        |--------------------------------------------------------------------------
        */

        $hashedPassword = password_hash(
            $newPassword,
            PASSWORD_DEFAULT
        );


        /*
        |--------------------------------------------------------------------------
        | Update Password
        |--------------------------------------------------------------------------
        */

        $stmt = $conn->prepare("
            UPDATE users
            SET password = :password
            WHERE id = :id
        ");

        $stmt->execute([
            ":password" => $hashedPassword,
            ":id" => $userId
        ]);


        $success = "Password changed successfully.";

    }

}


/*
|--------------------------------------------------------------------------
| Get Updated User Information
|--------------------------------------------------------------------------
*/

$stmt = $conn->prepare("
    SELECT
        id,
        name,
        email,
        phone,
        role,
        created_at
    FROM users
    WHERE id = :id
    LIMIT 1
");

$stmt->execute([
    ":id" => $userId
]);

$user = $stmt->fetch(PDO::FETCH_ASSOC);


/*
|--------------------------------------------------------------------------
| User Not Found
|--------------------------------------------------------------------------
*/

if (!$user) {

    session_destroy();

    header("Location: login.php");
    exit;

}

?>


<?php include "includes/header.php"; ?>


<!-- =====================================================
     PROFILE PAGE
===================================================== -->

<div class="container py-5">


    <!-- Page Heading -->

    <div class="text-center mb-5">

        <h1 class="fw-bold">

            <i class="bi bi-person-circle text-success"></i>

            My Profile

        </h1>

        <p class="text-muted">

            Manage your ExotiVeg account information.

        </p>

    </div>


    <!-- Messages -->

    <?php if ($success): ?>

        <div class="alert alert-success">

            <i class="bi bi-check-circle"></i>

            <?php echo htmlspecialchars($success); ?>

        </div>

    <?php endif; ?>


    <?php if ($error): ?>

        <div class="alert alert-danger">

            <i class="bi bi-exclamation-circle"></i>

            <?php echo htmlspecialchars($error); ?>

        </div>

    <?php endif; ?>


    <div class="row g-4">


        <!-- =================================================
             PROFILE INFORMATION
        ================================================== -->

        <div class="col-lg-6">


            <div class="card shadow-sm border-0 h-100">


                <!-- Header -->

                <div class="card-header bg-success text-white">

                    <h5 class="mb-0">

                        <i class="bi bi-person"></i>

                        Profile Information

                    </h5>

                </div>


                <!-- Body -->

                <div class="card-body p-4">


                    <!-- Profile Icon -->

                    <div class="text-center mb-4">

                        <i
                            class="bi bi-person-circle text-success"
                            style="font-size: 80px;"
                        ></i>

                        <h4 class="mt-2">

                            <?php
                            echo htmlspecialchars($user["name"]);
                            ?>

                        </h4>

                        <span class="badge bg-success">

                            <?php
                            echo htmlspecialchars(
                                ucfirst($user["role"])
                            );
                            ?>

                        </span>

                    </div>


                    <!-- Email -->

                    <div class="mb-3">

                        <label class="form-label text-muted">

                            Email Address

                        </label>

                        <div class="form-control bg-light">

                            <i class="bi bi-envelope me-2"></i>

                            <?php
                            echo htmlspecialchars($user["email"]);
                            ?>

                        </div>

                    </div>


                    <!-- Member Since -->

                    <div>

                        <label class="form-label text-muted">

                            Member Since

                        </label>

                        <div class="form-control bg-light">

                            <i class="bi bi-calendar3 me-2"></i>

                            <?php
                            echo date(
                                "d M Y",
                                strtotime($user["created_at"])
                            );
                            ?>

                        </div>

                    </div>


                </div>

            </div>

        </div>


        <!-- =================================================
             EDIT PROFILE
        ================================================== -->

        <div class="col-lg-6">


            <div class="card shadow-sm border-0">


                <div class="card-header bg-dark text-white">

                    <h5 class="mb-0">

                        <i class="bi bi-pencil"></i>

                        Edit Profile

                    </h5>

                </div>


                <div class="card-body p-4">


                    <form
                        method="POST"
                        action="profile.php"
                    >


                        <!-- Name -->

                        <div class="mb-3">

                            <label class="form-label">

                                Full Name

                            </label>

                            <input
                                type="text"
                                name="name"
                                class="form-control"
                                value="<?php echo htmlspecialchars($user["name"]); ?>"
                                required
                            >

                        </div>


                        <!-- Email -->

                        <div class="mb-3">

                            <label class="form-label">

                                Email Address

                            </label>

                            <input
                                type="email"
                                class="form-control bg-light"
                                value="<?php echo htmlspecialchars($user["email"]); ?>"
                                readonly
                            >

                            <small class="text-muted">

                                Email cannot be changed.

                            </small>

                        </div>


                        <!-- Phone -->

                        <div class="mb-4">

                            <label class="form-label">

                                Phone Number

                            </label>

                            <input
                                type="tel"
                                name="phone"
                                class="form-control"
                                value="<?php echo htmlspecialchars($user["phone"] ?? ""); ?>"
                                maxlength="15"
                            >

                        </div>


                        <!-- Submit -->

                        <button
                            type="submit"
                            name="update_profile"
                            class="btn btn-success w-100"
                        >

                            <i class="bi bi-check-circle"></i>

                            Update Profile

                        </button>


                    </form>

                </div>

            </div>


        </div>


        <!-- =================================================
             CHANGE PASSWORD
        ================================================== -->

        <div class="col-lg-6">


            <div class="card shadow-sm border-0">


                <div class="card-header bg-warning">

                    <h5 class="mb-0">

                        <i class="bi bi-shield-lock"></i>

                        Change Password

                    </h5>

                </div>


                <div class="card-body p-4">


                    <form
                        method="POST"
                        action="profile.php"
                    >


                        <!-- Current Password -->

                        <div class="mb-3">

                            <label class="form-label">

                                Current Password

                            </label>

                            <input
                                type="password"
                                name="current_password"
                                class="form-control"
                                required
                            >

                        </div>


                        <!-- New Password -->

                        <div class="mb-3">

                            <label class="form-label">

                                New Password

                            </label>

                            <input
                                type="password"
                                name="new_password"
                                class="form-control"
                                minlength="6"
                                required
                            >

                        </div>


                        <!-- Confirm Password -->

                        <div class="mb-4">

                            <label class="form-label">

                                Confirm New Password

                            </label>

                            <input
                                type="password"
                                name="confirm_password"
                                class="form-control"
                                minlength="6"
                                required
                            >

                        </div>


                        <!-- Submit -->

                        <button
                            type="submit"
                            name="change_password"
                            class="btn btn-warning w-100"
                        >

                            <i class="bi bi-key"></i>

                            Change Password

                        </button>


                    </form>

                </div>

            </div>

        </div>


        <!-- =================================================
             ORDERS
        ================================================== -->

        <div class="col-lg-6">


            <div class="card shadow-sm border-0">


                <div class="card-body p-4 text-center">

                    <i
                        class="bi bi-box-seam text-success"
                        style="font-size: 55px;"
                    ></i>

                    <h5 class="mt-3">

                        My Orders

                    </h5>

                    <p class="text-muted">

                        View your previous and current orders.

                    </p>

                    <a
                        href="orders.php"
                        class="btn btn-outline-success"
                    >

                        <i class="bi bi-arrow-right"></i>

                        View Orders

                    </a>

                </div>

            </div>


        </div>


    </div>

</div>


<?php include "includes/footer.php"; ?>