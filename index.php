<?php
session_start();

if(!isset($_SESSION['username'])){
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Glow Beauty Studio</title>

    <link rel="stylesheet" href="style.css">
</head>
<body>

<nav>

    <div class="logo">
        Glow Beauty Studio
    </div>

    <ul>
        <li><a href="index.php">Home</a></li>
        <li><a href="about.php">About</a></li>
        <li><a href="services.php">Services</a></li>
        <li><a href="contact.php">Contact</a></li>
        <li><a href="logout.php">Logout</a></li>
    </ul>

</nav>

<section class="hero">

    <div class="hero-content">

        <h1>Reveal Your Natural Beauty</h1>

        <p>
            Luxury beauty treatments designed to make
            you feel confident, beautiful, and radiant.
        </p>

        <a href="services.php" class="btn">
            Explore Services
        </a>

    </div>

</section>

<section>

    <h2>Why Choose Us?</h2>

    <div class="features">

        <div class="feature-box">
            <h3>Expert Beauticians</h3>
            <p>Highly trained professionals.</p>
        </div>

        <div class="feature-box">
            <h3>Premium Products</h3>
            <p>Only the best beauty brands.</p>
        </div>

        <div class="feature-box">
            <h3>Relaxing Environment</h3>
            <p>A luxurious spa experience.</p>
        </div>

    </div>

</section>

<footer>
    <p>© 2026 Glow Beauty Studio. All Rights Reserved.</p>
</footer>

<script src="script.js"></script>

</body>
</html>