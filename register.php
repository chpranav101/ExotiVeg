<?php

require_once "includes/db.php";

$pageTitle = "Register | ExotiVeg";
$currentPage = "register";

$success = "";
$error = "";

$name = "";
$email = "";
$phone = "";


/*
|--------------------------------------------------------------------------
| Registration Form
|--------------------------------------------------------------------------
*/

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirmPassword = $_POST["confirm_password"] ?? "";


    /*
    |--------------------------------------------------------------------------
    | Validate Name
    |--------------------------------------------------------------------------
    */

    if ($name === "") {

        $error = "Please enter your name.";

    }


    /*
    |--------------------------------------------------------------------------
    | Validate Email
    |--------------------------------------------------------------------------
    */

    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $error = "Please enter a valid email address.";

    }


    /*
    |--------------------------------------------------------------------------
    | Validate Password
    |--------------------------------------------------------------------------
    */

    elseif (strlen($password) < 6) {

        $error = "Password must contain at least 6 characters.";

    }


    /*
    |--------------------------------------------------------------------------
    | Confirm Password
    |--------------------------------------------------------------------------
    */

    elseif ($password !== $confirmPassword) {

        $error = "Passwords do not match.";

    }


    /*
    |--------------------------------------------------------------------------
    | Check Existing Email
    |--------------------------------------------------------------------------
    */

    else {

        $stmt = $conn->prepare("
            SELECT id
            FROM users
            WHERE email = :email
        ");

        $stmt->execute([
            ":email" => $email
        ]);

        $existingUser = $stmt->fetch(PDO::FETCH_ASSOC);


        if ($existingUser) {

            $error = "An account with this email already exists.";

        }


        /*
        |--------------------------------------------------------------------------
        | Create New User
        |--------------------------------------------------------------------------
        */

        else {

            // Securely hash password
            $hashedPassword = password_hash(
                $password,
                PASSWORD_DEFAULT
            );


            $stmt = $conn->prepare("
                INSERT INTO users
                (
                    name,
                    email,
                    phone,
                    password,
                    role
                )
                VALUES
                (
                    :name,
                    :email,
                    :phone,
                    :password,
                    'customer'
                )
            ");


            $stmt->execute([
                ":name" => $name,
                ":email" => $email,
                ":phone" => $phone,
                ":password" => $hashedPassword
            ]);


            $success = "Registration successful! You can now login.";


            // Clear form fields
            $name = "";
            $email = "";
            $phone = "";

        }
    }
}

?>


<?php include "includes/header.php"; ?>


<!-- Registration Section -->

<div class="container py-5">

    <div class="row justify-content-center">

        <div class="col-lg-6 col-md-8">

            <div class="card shadow-sm border-0">


                <!-- Card Header -->

                <div class="card-header bg-success text-white text-center py-3">

                    <h4 class="mb-0">

                        <i class="bi bi-person-plus"></i>

                        Create Your Account

                    </h4>

                </div>


                <!-- Card Body -->

                <div class="card-body p-4">


                    <!-- Success Message -->

                    <?php if ($success): ?>

                        <div class="alert alert-success">

                            <i class="bi bi-check-circle"></i>

                            <?php echo htmlspecialchars($success); ?>

                        </div>

                    <?php endif; ?>


                    <!-- Error Message -->

                    <?php if ($error): ?>

                        <div class="alert alert-danger">

                            <i class="bi bi-exclamation-circle"></i>

                            <?php echo htmlspecialchars($error); ?>

                        </div>

                    <?php endif; ?>


                    <!-- Registration Form -->

                    <form
                        method="POST"
                        action="register.php"
                    >


                        <!-- Full Name -->

                        <div class="mb-3">

                            <label class="form-label">

                                Full Name

                            </label>

                            <input
                                type="text"
                                name="name"
                                class="form-control"
                                placeholder="Enter your full name"
                                value="<?php echo htmlspecialchars($name); ?>"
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
                                name="email"
                                class="form-control"
                                placeholder="Enter your email"
                                value="<?php echo htmlspecialchars($email); ?>"
                                required
                            >

                        </div>


                        <!-- Phone -->

                        <div class="mb-3">

                            <label class="form-label">

                                Phone Number

                            </label>

                            <input
                                type="tel"
                                name="phone"
                                class="form-control"
                                placeholder="Enter your phone number"
                                value="<?php echo htmlspecialchars($phone); ?>"
                                maxlength="15"
                            >

                        </div>


                        <!-- Password -->

                        <div class="mb-3">

                            <label class="form-label">

                                Password

                            </label>

                            <input
                                type="password"
                                name="password"
                                class="form-control"
                                placeholder="Minimum 6 characters"
                                required
                            >

                        </div>


                        <!-- Confirm Password -->

                        <div class="mb-4">

                            <label class="form-label">

                                Confirm Password

                            </label>

                            <input
                                type="password"
                                name="confirm_password"
                                class="form-control"
                                placeholder="Re-enter your password"
                                required
                            >

                        </div>


                        <!-- Register Button -->

                        <button
                            type="submit"
                            class="btn btn-success w-100"
                        >

                            <i class="bi bi-person-plus"></i>

                            Create Account

                        </button>


                    </form>


                    <!-- Login Link -->

                    <div class="text-center mt-4">

                        <p class="mb-0 text-muted">

                            Already have an account?

                            <a
                                href="login.php"
                                class="text-success fw-bold"
                            >

                                Login here

                            </a>

                        </p>

                    </div>


                </div>

            </div>

        </div>

    </div>

</div>


<?php include "includes/footer.php"; ?>