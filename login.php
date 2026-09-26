<?php

session_start();

require_once "includes/db.php";

$pageTitle = "Login | ExotiVeg";
$currentPage = "login";

$error = "";

$email = "";


/*
|--------------------------------------------------------------------------
| Login Form
|--------------------------------------------------------------------------
*/

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";


    /*
    |--------------------------------------------------------------------------
    | Validate Input
    |--------------------------------------------------------------------------
    */

    if ($email === "" || $password === "") {

        $error = "Please enter your email and password.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $error = "Please enter a valid email address.";

    } else {


        /*
        |--------------------------------------------------------------------------
        | Find User
        |--------------------------------------------------------------------------
        */

        $stmt = $conn->prepare("
            SELECT
                id,
                name,
                email,
                phone,
                password,
                role
            FROM users
            WHERE email = :email
            LIMIT 1
        ");

        $stmt->execute([
            ":email" => $email
        ]);

        $user = $stmt->fetch(PDO::FETCH_ASSOC);


        /*
        |--------------------------------------------------------------------------
        | Verify User
        |--------------------------------------------------------------------------
        */

        if ($user && password_verify($password, $user["password"])) {


            /*
            |--------------------------------------------------------------------------
            | Create Login Session
            |--------------------------------------------------------------------------
            */

            $_SESSION["user_id"] = $user["id"];
            $_SESSION["user_name"] = $user["name"];
            $_SESSION["user_email"] = $user["email"];
            $_SESSION["user_phone"] = $user["phone"];
            $_SESSION["user_role"] = $user["role"];


            /*
            |--------------------------------------------------------------------------
            | Redirect
            |--------------------------------------------------------------------------
            */

            if ($user["role"] === "admin") {

                header("Location: admin/index.php");
                exit;

            } else {

                header("Location: index.php");
                exit;

            }

        } else {

            $error = "Invalid email or password.";

        }
    }
}

?>


<?php include "includes/header.php"; ?>


<!-- Login Section -->

<div class="container py-5">

    <div class="row justify-content-center">

        <div class="col-lg-5 col-md-7">

            <div class="card shadow-sm border-0">


                <!-- Card Header -->

                <div class="card-header bg-success text-white text-center py-3">

                    <h4 class="mb-0">

                        <i class="bi bi-box-arrow-in-right"></i>

                        Login to ExotiVeg

                    </h4>

                </div>


                <!-- Card Body -->

                <div class="card-body p-4">


                    <!-- Error Message -->

                    <?php if ($error): ?>

                        <div class="alert alert-danger">

                            <i class="bi bi-exclamation-circle"></i>

                            <?php echo htmlspecialchars($error); ?>

                        </div>

                    <?php endif; ?>


                    <!-- Login Form -->

                    <form
                        method="POST"
                        action="login.php"
                    >


                        <!-- Email -->

                        <div class="mb-3">

                            <label class="form-label">

                                Email Address

                            </label>

                            <input
                                type="email"
                                name="email"
                                class="form-control"
                                placeholder="Enter your email"
                                value="<?php echo htmlspecialchars($email); ?>"
                                required
                            >

                        </div>


                        <!-- Password -->

                        <div class="mb-4">

                            <label class="form-label">

                                Password

                            </label>

                            <input
                                type="password"
                                name="password"
                                class="form-control"
                                placeholder="Enter your password"
                                required
                            >

                        </div>


                        <!-- Login Button -->

                        <button
                            type="submit"
                            class="btn btn-success w-100"
                        >

                            <i class="bi bi-box-arrow-in-right"></i>

                            Login

                        </button>


                    </form>


                    <!-- Register Link -->

                    <div class="text-center mt-4">

                        <p class="mb-0 text-muted">

                            Don't have an account?

                            <a
                                href="register.php"
                                class="text-success fw-bold"
                            >

                                Create Account

                            </a>

                        </p>

                    </div>


                </div>

            </div>

        </div>

    </div>

</div>


<?php include "includes/footer.php"; ?>