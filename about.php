<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us | Glow Beauty Studio</title>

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

<section class="about-section">

    <div class="about-image">

        <img
        src="https://images.unsplash.com/photo-1522335789203-aabd1fc54bc9?w=800"
        alt="Beauty salon interior">

    </div>

    <div class="about-text">

        <h1>About Glow Beauty Studio</h1>

        <p>
            Glow Beauty Studio was founded with the goal of helping
            clients look and feel their absolute best. We believe
            beauty begins with confidence and our mission is to
            provide luxury beauty experiences in a relaxing and
            welcoming environment.
        </p>

        <p>
            Our beauty specialists are trained in the latest
            techniques and use premium products to ensure every
            client receives exceptional service.
        </p>

        <h2>Our Vision</h2>

        <p>
            To become Grenada's leading beauty destination,
            recognized for professionalism, innovation,
            and outstanding customer care.
        </p>

    </div>

</section>

<section>

    <h2>Meet Our Team</h2>

    <div class="team-grid">

        <div class="team-card">

            <img
            src="https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=600"
            alt="Lead Makeup Artist">

            <h3>Jessica Lewis</h3>

            <p>Lead Makeup Artist</p>

        </div>

        <div class="team-card">

            <img
            src="https://images.unsplash.com/photo-1438761681033-6461ffad8d80?w=600"
            alt="Skincare Specialist">

            <h3>Sophia Charles</h3>

            <p>Skincare Specialist</p>

        </div>

        <div class="team-card">

            <img
            src="https://images.unsplash.com/photo-1488426862026-3ee34a7d66df?w=600"
            alt="Beauty Therapist">

            <h3>Amelia Roberts</h3>

            <p>Beauty Therapist</p>

        </div>

    </div>

</section>

<footer>

    <p>
        © 2026 Glow Beauty Studio. All Rights Reserved.
    </p>

</footer>

</body>
</html>