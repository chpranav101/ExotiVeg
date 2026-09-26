<?php

session_start();

require_once "../includes/db.php";


// Admin Authentication
if (!isset($_SESSION["user_id"]) || ($_SESSION["user_role"] ?? "") !== "admin") {

    header("Location: ../login.php");
    exit;

}


$pageTitle = "Contact Messages | ExotiVeg Admin";


// Handle Status Update
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["update_status"])) {

    $messageId = (int)($_POST["message_id"] ?? 0);
    $newStatus = $_POST["status"] ?? "";

    $allowedStatuses = [
        "New",
        "Read",
        "Replied"
    ];

    if (
        $messageId > 0 &&
        in_array($newStatus, $allowedStatuses, true)
    ) {

        $stmt = $conn->prepare(
            "UPDATE contact_messages
             SET status = :status
             WHERE id = :id"
        );

        $stmt->execute([
            ":status" => $newStatus,
            ":id" => $messageId
        ]);

    }

    header("Location: messages.php");
    exit;

}


// Handle Delete
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["delete_message"])) {

    $messageId = (int)($_POST["message_id"] ?? 0);

    if ($messageId > 0) {

        $stmt = $conn->prepare(
            "DELETE FROM contact_messages
             WHERE id = :id"
        );

        $stmt->execute([
            ":id" => $messageId
        ]);

    }

    header("Location: messages.php");
    exit;

}


// Fetch Messages
$stmt = $conn->query(
    "SELECT *
     FROM contact_messages
     ORDER BY created_at DESC"
);

$messages = $stmt->fetchAll(PDO::FETCH_ASSOC);


// Count Messages
$totalMessages = count($messages);

$newMessages = 0;
$readMessages = 0;
$repliedMessages = 0;

foreach ($messages as $message) {

    if ($message["status"] === "New") {
        $newMessages++;
    }

    if ($message["status"] === "Read") {
        $readMessages++;
    }

    if ($message["status"] === "Replied") {
        $repliedMessages++;
    }

}


include "includes/admin_header.php";

?>

<div class="container-fluid py-4">

    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h2 class="fw-bold mb-1">
                Contact Messages
            </h2>

            <p class="text-muted mb-0">
                Manage messages received from customers.
            </p>

        </div>

    </div>


    <!-- Statistics -->
    <div class="row g-4 mb-4">

        <!-- Total -->
        <div class="col-md-6 col-xl-3">

            <div class="card border-0 shadow-sm">

                <div class="card-body">

                    <div class="d-flex justify-content-between">

                        <div>

                            <p class="text-muted mb-1">
                                Total Messages
                            </p>

                            <h3 class="fw-bold mb-0">
                                <?php echo $totalMessages; ?>
                            </h3>

                        </div>

                        <div class="text-primary fs-2">

                            <i class="bi bi-envelope"></i>

                        </div>

                    </div>

                </div>

            </div>

        </div>


        <!-- New -->
        <div class="col-md-6 col-xl-3">

            <div class="card border-0 shadow-sm">

                <div class="card-body">

                    <div class="d-flex justify-content-between">

                        <div>

                            <p class="text-muted mb-1">
                                New
                            </p>

                            <h3 class="fw-bold mb-0">
                                <?php echo $newMessages; ?>
                            </h3>

                        </div>

                        <div class="text-danger fs-2">

                            <i class="bi bi-envelope-fill"></i>

                        </div>

                    </div>

                </div>

            </div>

        </div>


        <!-- Read -->
        <div class="col-md-6 col-xl-3">

            <div class="card border-0 shadow-sm">

                <div class="card-body">

                    <div class="d-flex justify-content-between">

                        <div>

                            <p class="text-muted mb-1">
                                Read
                            </p>

                            <h3 class="fw-bold mb-0">
                                <?php echo $readMessages; ?>
                            </h3>

                        </div>

                        <div class="text-warning fs-2">

                            <i class="bi bi-envelope-open"></i>

                        </div>

                    </div>

                </div>

            </div>

        </div>


        <!-- Replied -->
        <div class="col-md-6 col-xl-3">

            <div class="card border-0 shadow-sm">

                <div class="card-body">

                    <div class="d-flex justify-content-between">

                        <div>

                            <p class="text-muted mb-1">
                                Replied
                            </p>

                            <h3 class="fw-bold mb-0">
                                <?php echo $repliedMessages; ?>
                            </h3>

                        </div>

                        <div class="text-success fs-2">

                            <i class="bi bi-reply-fill"></i>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>


    <!-- Messages Table -->
    <div class="card border-0 shadow-sm">

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead class="table-light">

                        <tr>

                            <th>#</th>

                            <th>Customer</th>

                            <th>Contact</th>

                            <th>Subject</th>

                            <th>Status</th>

                            <th>Date</th>

                            <th class="text-center">
                                Actions
                            </th>

                        </tr>

                    </thead>


                    <tbody>

                    <?php if (empty($messages)): ?>

                        <tr>

                            <td
                                colspan="7"
                                class="text-center py-5 text-muted"
                            >

                                <i class="bi bi-inbox fs-1 d-block mb-2"></i>

                                No contact messages found.

                            </td>

                        </tr>

                    <?php else: ?>


                        <?php foreach ($messages as $message): ?>

                            <?php

                            $statusClass = "bg-secondary";

                            if ($message["status"] === "New") {
                                $statusClass = "bg-danger";
                            } elseif ($message["status"] === "Read") {
                                $statusClass = "bg-warning text-dark";
                            } elseif ($message["status"] === "Replied") {
                                $statusClass = "bg-success";
                            }

                            ?>


                            <tr>

                                <!-- ID -->
                                <td>

                                    <?php echo (int)$message["id"]; ?>

                                </td>


                                <!-- Customer -->
                                <td>

                                    <strong>
                                        <?php
                                        echo htmlspecialchars(
                                            $message["name"]
                                        );
                                        ?>
                                    </strong>

                                </td>


                                <!-- Contact -->
                                <td>

                                    <div>
                                        <i class="bi bi-envelope me-1"></i>

                                        <?php
                                        echo htmlspecialchars(
                                            $message["email"]
                                        );
                                        ?>
                                    </div>


                                    <?php if (!empty($message["phone"])): ?>

                                        <small class="text-muted">

                                            <i class="bi bi-telephone me-1"></i>

                                            <?php
                                            echo htmlspecialchars(
                                                $message["phone"]
                                            );
                                            ?>

                                        </small>

                                    <?php endif; ?>

                                </td>


                                <!-- Subject -->
                                <td>

                                    <?php
                                    echo htmlspecialchars(
                                        $message["subject"]
                                    );
                                    ?>

                                </td>


                                <!-- Status -->
                                <td>

                                    <span
                                        class="badge <?php echo $statusClass; ?>"
                                    >

                                        <?php
                                        echo htmlspecialchars(
                                            $message["status"]
                                        );
                                        ?>

                                    </span>

                                </td>


                                <!-- Date -->
                                <td>

                                    <?php
                                    echo date(
                                        "d M Y, h:i A",
                                        strtotime($message["created_at"])
                                    );
                                    ?>

                                </td>


                                <!-- Actions -->
                                <td class="text-center">

                                    <button
                                        type="button"
                                        class="btn btn-sm btn-outline-primary"
                                        data-bs-toggle="modal"
                                        data-bs-target="#messageModal<?php echo $message["id"]; ?>"
                                        title="View Message"
                                    >

                                        <i class="bi bi-eye"></i>

                                    </button>


                                    <button
                                        type="button"
                                        class="btn btn-sm btn-outline-danger"
                                        data-bs-toggle="modal"
                                        data-bs-target="#deleteModal<?php echo $message["id"]; ?>"
                                        title="Delete Message"
                                    >

                                        <i class="bi bi-trash"></i>

                                    </button>

                                </td>

                            </tr>


                        <?php endforeach; ?>


                    <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>


<!-- View / Update Modals -->
<?php foreach ($messages as $message): ?>

<div
    class="modal fade"
    id="messageModal<?php echo $message["id"]; ?>"
    tabindex="-1"
    aria-hidden="true"
>

    <div class="modal-dialog modal-lg modal-dialog-centered">

        <div class="modal-content">

            <div class="modal-header">

                <h5 class="modal-title">

                    <i class="bi bi-envelope-open me-2"></i>

                    Message Details

                </h5>

                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="modal"
                ></button>

            </div>


            <div class="modal-body">

                <div class="row g-3">

                    <div class="col-md-6">

                        <strong>Name</strong>

                        <p class="mb-0">

                            <?php
                            echo htmlspecialchars(
                                $message["name"]
                            );
                            ?>

                        </p>

                    </div>


                    <div class="col-md-6">

                        <strong>Email</strong>

                        <p class="mb-0">

                            <?php
                            echo htmlspecialchars(
                                $message["email"]
                            );
                            ?>

                        </p>

                    </div>


                    <div class="col-md-6">

                        <strong>Phone</strong>

                        <p class="mb-0">

                            <?php

                            echo !empty($message["phone"])
                                ? htmlspecialchars($message["phone"])
                                : "Not provided";

                            ?>

                        </p>

                    </div>


                    <div class="col-md-6">

                        <strong>Date</strong>

                        <p class="mb-0">

                            <?php
                            echo date(
                                "d M Y, h:i A",
                                strtotime($message["created_at"])
                            );
                            ?>

                        </p>

                    </div>


                    <div class="col-12">

                        <strong>Subject</strong>

                        <p class="mb-0">

                            <?php
                            echo htmlspecialchars(
                                $message["subject"]
                            );
                            ?>

                        </p>

                    </div>


                    <div class="col-12">

                        <strong>Message</strong>

                        <div class="border rounded p-3 mt-2 bg-light">

                            <?php
                            echo nl2br(
                                htmlspecialchars(
                                    $message["message"]
                                )
                            );
                            ?>

                        </div>

                    </div>


                    <!-- Status Update -->
                    <div class="col-12">

                        <form method="POST">

                            <input
                                type="hidden"
                                name="message_id"
                                value="<?php echo (int)$message["id"]; ?>"
                            >

                            <label
                                class="form-label fw-semibold"
                            >
                                Update Status
                            </label>

                            <div class="d-flex gap-2">

                                <select
                                    name="status"
                                    class="form-select"
                                >

                                    <option
                                        value="New"
                                        <?php
                                        echo $message["status"] === "New"
                                            ? "selected"
                                            : "";
                                        ?>
                                    >
                                        New
                                    </option>

                                    <option
                                        value="Read"
                                        <?php
                                        echo $message["status"] === "Read"
                                            ? "selected"
                                            : "";
                                        ?>
                                    >
                                        Read
                                    </option>

                                    <option
                                        value="Replied"
                                        <?php
                                        echo $message["status"] === "Replied"
                                            ? "selected"
                                            : "";
                                        ?>
                                    >
                                        Replied
                                    </option>

                                </select>


                                <button
                                    type="submit"
                                    name="update_status"
                                    class="btn btn-success"
                                >

                                    Update

                                </button>

                            </div>

                        </form>

                    </div>

                </div>

            </div>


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


<!-- Delete Confirmation Modal -->
<div
    class="modal fade"
    id="deleteModal<?php echo $message["id"]; ?>"
    tabindex="-1"
    aria-hidden="true"
>

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content">

            <div class="modal-header">

                <h5 class="modal-title text-danger">

                    <i class="bi bi-trash me-2"></i>

                    Delete Message

                </h5>

                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="modal"
                ></button>

            </div>


            <div class="modal-body">

                <p class="mb-0">

                    Are you sure you want to delete this message?

                </p>

            </div>


            <div class="modal-footer">

                <button
                    type="button"
                    class="btn btn-secondary"
                    data-bs-dismiss="modal"
                >

                    Cancel

                </button>


                <form method="POST">

                    <input
                        type="hidden"
                        name="message_id"
                        value="<?php echo (int)$message["id"]; ?>"
                    >

                    <button
                        type="submit"
                        name="delete_message"
                        class="btn btn-danger"
                    >

                        <i class="bi bi-trash me-1"></i>

                        Delete

                    </button>

                </form>

            </div>

        </div>

    </div>

</div>

<?php endforeach; ?>


<?php include "includes/admin_footer.php"; ?>