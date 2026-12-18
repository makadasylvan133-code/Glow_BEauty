<?php
session_start();

// Only logged-in users can submit messages
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

// Only accept form submissions
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: contact.php");
    exit();
}

// Get submitted form data safely
$fullname = trim($_POST['fullname'] ?? '');
$email = trim($_POST['email'] ?? '');
$service = trim($_POST['service'] ?? '');
$message = trim($_POST['message'] ?? '');

// List of available services
$allowed_services = [
    "Facial Treatment",
    "Professional Makeup",
    "Hair Styling",
    "Massage Therapy",
    "Manicure & Pedicure",
    "Eyelash Extensions"
];

// Validate submitted information
if (
    $fullname === '' ||
    !filter_var($email, FILTER_VALIDATE_EMAIL) ||
    !in_array($service, $allowed_services, true) ||
    $message === '' ||
    strlen($fullname) > 100 ||
    strlen($email) > 100 ||
    strlen($service) > 100 ||
    strlen($message) > 2000
) {
    header("Location: contact.php?status=invalid");
    exit();
}

// Insert the message into MySQL
try {

    require_once "db.php";

    // Prepared statement prevents SQL injection
    $sql = "INSERT INTO messages
            (fullname, email, service, message)
            VALUES (?, ?, ?, ?)";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param(
        $stmt,
        "ssss",
        $fullname,
        $email,
        $service,
        $message
    );

    mysqli_stmt_execute($stmt);

    mysqli_stmt_close($stmt);
    mysqli_close($conn);

    // Return to the contact page after success
    header("Location: contact.php?status=success");
    exit();

} catch (mysqli_sql_exception $e) {

    // Record the actual error in server logs
    error_log("Contact form error: " . $e->getMessage());

    // Show a safe error message to the user
    header("Location: contact.php?status=error");
    exit();
}
?>