<?php

require_once "includes/db.php";

$pageTitle = "Contact | ExotiVeg";
$currentPage = "contact";

$successMessage = "";
$errorMessage = "";


// Handle Contact Form Submission
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $subject = trim($_POST["subject"] ?? "");
    $message = trim($_POST["message"] ?? "");


    // Basic validation
    if (
        empty($name) ||
        empty($email) ||
        empty($subject) ||
        empty($message)
    ) {

        $errorMessage = "Please fill in all required fields.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $errorMessage = "Please enter a valid email address.";

    } else {

        try {

            $sql = "INSERT INTO contact_messages
                    (name, email, phone, subject, message)
                    VALUES
                    (:name, :email, :phone, :subject, :message)";

            $stmt = $conn->prepare($sql);

            $stmt->execute([
                ":name" => $name,
                ":email" => $email,
                ":phone" => $phone,
                ":subject" => $subject,
                ":message" => $message
            ]);

            $successMessage =
                "Thank you! Your message has been sent successfully.";

        } catch (PDOException $e) {

            $errorMessage =
                "Something went wrong. Please try again later.";
        }
    }
}


include "includes/header.php";

?>

<div class="container py-5">

    <!-- Page Header -->
    <div class="text-center mb-5">

        <h1 class="fw-bold">
            Contact Us
        </h1>

        <p class="text-muted">
            Get in touch with the ExotiVeg team. We're happy to help!
        </p>

    </div>


    <!-- Success Message -->
    <?php if (!empty($successMessage)): ?>

        <div
            class="alert alert-success alert-dismissible fade show"
            role="alert"
        >

            <i class="bi bi-check-circle-fill me-2"></i>

            <?php echo htmlspecialchars($successMessage); ?>

            <button
                type="button"
                class="btn-close"
                data-bs-dismiss="alert"
            ></button>

        </div>

    <?php endif; ?>


    <!-- Error Message -->
    <?php if (!empty($errorMessage)): ?>

        <div
            class="alert alert-danger alert-dismissible fade show"
            role="alert"
        >

            <i class="bi bi-exclamation-triangle-fill me-2"></i>

            <?php echo htmlspecialchars($errorMessage); ?>

            <button
                type="button"
                class="btn-close"
                data-bs-dismiss="alert"
            ></button>

        </div>

    <?php endif; ?>


    <div class="row g-4">

        <!-- Contact Information -->
        <div class="col-lg-5">

            <div class="card shadow-sm border-0 h-100">

                <div class="card-body p-4">

                    <h3 class="fw-bold mb-4">
                        Get In Touch
                    </h3>

                    <p class="text-muted mb-4">

                        Have questions about our exotic vegetables,
                        orders, delivery, or anything else?
                        Contact us and our team will be happy to assist you.

                    </p>


                    <!-- Address -->
                    <div class="d-flex mb-4">

                        <div class="me-3">

                            <i class="bi bi-geo-alt-fill fs-3 text-success"></i>

                        </div>

                        <div>

                            <h6 class="fw-bold mb-1">
                                Address
                            </h6>

                            <p class="text-muted mb-0">

                                ExotiVeg<br>
                                Pune, Maharashtra, India

                            </p>

                        </div>

                    </div>


                    <!-- Phone -->
                    <div class="d-flex mb-4">

                        <div class="me-3">

                            <i class="bi bi-telephone-fill fs-3 text-success"></i>

                        </div>

                        <div>

                            <h6 class="fw-bold mb-1">
                                Phone
                            </h6>

                            <p class="text-muted mb-0">
                                +91 98765 43210
                            </p>

                        </div>

                    </div>


                    <!-- Email -->
                    <div class="d-flex mb-4">

                        <div class="me-3">

                            <i class="bi bi-envelope-fill fs-3 text-success"></i>

                        </div>

                        <div>

                            <h6 class="fw-bold mb-1">
                                Email
                            </h6>

                            <p class="text-muted mb-0">
                                support@exotiveg.com
                            </p>

                        </div>

                    </div>


                    <!-- Working Hours -->
                    <div class="d-flex">

                        <div class="me-3">

                            <i class="bi bi-clock-fill fs-3 text-success"></i>

                        </div>

                        <div>

                            <h6 class="fw-bold mb-1">
                                Working Hours
                            </h6>

                            <p class="text-muted mb-0">

                                Monday - Saturday<br>
                                9:00 AM - 7:00 PM

                            </p>

                        </div>

                    </div>

                </div>

            </div>

        </div>


        <!-- Contact Form -->
        <div class="col-lg-7">

            <div class="card shadow-sm border-0">

                <div class="card-body p-4">

                    <h3 class="fw-bold mb-4">
                        Send Us a Message
                    </h3>


                    <form method="POST" action="">

                        <!-- Name -->
                        <div class="mb-3">

                            <label
                                for="name"
                                class="form-label fw-semibold"
                            >
                                Full Name
                            </label>

                            <input
                                type="text"
                                class="form-control"
                                id="name"
                                name="name"
                                placeholder="Enter your name"
                                required
                            >

                        </div>


                        <!-- Email -->
                        <div class="mb-3">

                            <label
                                for="email"
                                class="form-label fw-semibold"
                            >
                                Email Address
                            </label>

                            <input
                                type="email"
                                class="form-control"
                                id="email"
                                name="email"
                                placeholder="Enter your email"
                                required
                            >

                        </div>


                        <!-- Phone -->
                        <div class="mb-3">

                            <label
                                for="phone"
                                class="form-label fw-semibold"
                            >
                                Phone Number
                            </label>

                            <input
                                type="tel"
                                class="form-control"
                                id="phone"
                                name="phone"
                                placeholder="Enter your phone number"
                            >

                        </div>


                        <!-- Subject -->
                        <div class="mb-3">

                            <label
                                for="subject"
                                class="form-label fw-semibold"
                            >
                                Subject
                            </label>

                            <input
                                type="text"
                                class="form-control"
                                id="subject"
                                name="subject"
                                placeholder="Enter subject"
                                required
                            >

                        </div>


                        <!-- Message -->
                        <div class="mb-4">

                            <label
                                for="message"
                                class="form-label fw-semibold"
                            >
                                Message
                            </label>

                            <textarea
                                class="form-control"
                                id="message"
                                name="message"
                                rows="5"
                                placeholder="Write your message here..."
                                required
                            ></textarea>

                        </div>


                        <!-- Submit Button -->
                        <button
                            type="submit"
                            class="btn btn-success px-4"
                        >

                            <i class="bi bi-send me-2"></i>

                            Send Message

                        </button>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>


<?php include "includes/footer.php"; ?>