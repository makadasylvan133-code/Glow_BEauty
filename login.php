<?php
session_start();

// Redirect users who are already logged in
if (isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login | Glow Beauty Studio</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

<main class="login-box">

    <h1>Glow Beauty Studio</h1>

    <h2>Member Login</h2>

    <p>Welcome! Please log in to access our beauty services.</p>

    <br>

    <form action="process_login.php" method="POST">

        <label for="username">Username</label>

        <input
            type="text"
            id="username"
            name="username"
            placeholder="Enter your username"
            autocomplete="username"
            required
        >

        <label for="password">Password</label>

        <input
            type="password"
            id="password"
            name="password"
            placeholder="Enter your password"
            autocomplete="current-password"
            required
        >

        <button type="submit">
            Login
        </button>

    </form>

</main>

</body>
</html>