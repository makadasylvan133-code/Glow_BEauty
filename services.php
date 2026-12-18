<?php
session_start();

// Redirect users who are not logged in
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

    <title>Services | Glow Beauty Studio</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

<!-- NAVIGATION BAR -->
<nav>
    <div class="logo">Glow Beauty Studio</div>

    <ul>
        <li><a href="index.php">Home</a></li>
        <li><a href="about.php">About</a></li>
        <li><a href="services.php" aria-current="page">Services</a></li>
        <li><a href="contact.php">Contact</a></li>
        <li><a href="logout.php">Logout</a></li>
    </ul>
</nav>

<!-- MAIN CONTENT -->
<main>

<section class="services-section">

    <h1 class="page-title">Our Beauty Services</h1>

    <p class="page-description">
        Discover our professional beauty treatments
        designed to help you look and feel your best.
    </p>

    <div class="services-grid">

        <!-- FACIAL TREATMENTS -->
        <div class="service-card">

            <img
                src="https://images.unsplash.com/photo-1515377905703-c4788e51af15?w=700"
                alt="Relaxing facial and skincare treatment"
                loading="lazy">

            <h2>Facial Treatments</h2>

            <p>
                Deep cleansing and skin rejuvenation
                treatments for healthy, glowing skin.
            </p>

        </div>

        <!-- PROFESSIONAL MAKEUP -->
        <div class="service-card">

            <img
                src="https://images.unsplash.com/photo-1596704017254-9d7f0e724f93?w=700"
                alt="Professional beauty makeup"
                loading="lazy">

            <h2>Professional Makeup</h2>

            <p>
                Bridal, graduation, and special occasion
                makeup services tailored to your style.
            </p>

        </div>

        <!-- HAIR STYLING -->
        <div class="service-card">

            <img
                src="https://images.unsplash.com/photo-1521590832167-7bcbfaa6381f?w=700"
                alt="Professional hair styling services"
                loading="lazy">

            <h2>Hair Styling</h2>

            <p>
                Trendy cuts, professional styling,
                and hair treatments for every occasion.
            </p>

        </div>

        <!-- MASSAGE THERAPY -->
        <div class="service-card">

            <img
                src="https://images.unsplash.com/photo-1519823551278-64ac92734fb1?w=700"
                alt="Relaxing massage therapy treatment"
                loading="lazy">

            <h2>Massage Therapy</h2>

            <p>
                Relax and rejuvenate with our luxury
                massage and wellness treatments.
            </p>

        </div>

        <!-- MANICURE AND PEDICURE -->
        <div class="service-card">
