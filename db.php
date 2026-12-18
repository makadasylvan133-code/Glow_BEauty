<?php
// Glow Beauty Studio Database Connection

// Retrieve database credentials from Render
$host = getenv('DB_HOST');
$username = getenv('DB_USER');
$password = getenv('DB_PASSWORD');
$database = getenv('DB_NAME');
$port = getenv('DB_PORT') ?: 3306;

// Check required configuration
if (!$host || !$username || $password === false || !$database) {
    error_log("Missing database environment variables.");
    http_response_code(503);
    exit("Database is not configured. Please contact the administrator.");
}

// Connect to MySQL
try {

    $conn = new mysqli(
        $host,
        $username,
        $password,
        $database,
        (int)$port
    );

    $conn->set_charset("utf8mb4");

} catch (mysqli_sql_exception $e) {

    // Record the error without exposing credentials
    error_log("Database connection error: " . $e->getMessage());

    http_response_code(503);
    exit("Database connection unavailable. Please try again later.");
}
?>