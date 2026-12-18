<?php
session_start();

// Only allow login form submissions
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: login.php");
    exit();
}

// Connect to MySQL
require_once "db.php";

// Get submitted information
$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

// Check required fields
if ($username === '' || $password === '') {
    header("Location: login.php?error=missing");
    exit();
}

// Use a prepared statement to prevent SQL injection
$sql = "SELECT id, username, password
        FROM users
        WHERE username = ?
        LIMIT 1";

$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param($stmt, "s", $username);

mysqli_stmt_execute($stmt);

mysqli_stmt_bind_result(
    $stmt,
    $user_id,
    $db_username,
    $stored_password
);

// Check whether the account exists
$valid_login = false;

if (mysqli_stmt_fetch($stmt)) {

    // Verify the entered password against its stored hash
    if (password_verify($password, $stored_password)) {
        $valid_login = true;
    }
}

mysqli_stmt_close($stmt);

if ($valid_login) {

    // Regenerate the session ID after login
    session_regenerate_id(true);

    $_SESSION['user_id'] = $user_id;
    $_SESSION['username'] = $db_username;

    // Redirect successfully logged-in users
    header("Location: index.php");
    exit();

} else {

    // Return to login page
    header("Location: login.php?error=invalid");
    exit();
}

?>