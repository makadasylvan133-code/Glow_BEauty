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

    <title>Contact Us | Glow Beauty Studio</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

<!-- NAVIGATION BAR -->
<nav>
    <div class="logo">Glow Beauty Studio</div>

    <ul>
        <li><a href="index.php">Home</a></li>
        <li><a href="about.php">About</a></li>
        <li><a href="services.php">Services</a></li>
        <li><a href="contact.php" aria-current="page">Contact</a></li>
        <li><a href="logout.php">Logout</a></li>
    </ul>
</nav>

<!-- CONTACT SECTION -->
<main>
<section class="contact-section">

    <!-- BUSINESS INFORMATION -->
    <div class="contact-info">

        <h1>Contact Us</h1>

        <p>
            We would love to hear from you!
            Book an appointment or send us a message.
            Our team will respond as soon as possible.
        </p>

        <h3>Our Location</h3>
        <p>Beauty Street, St. George's, Grenada</p>

        <h3>Phone Number</h3>
        <p>+1 (473) 555-1234</p>

        <h3>Email Address</h3>
        <p>info@glowbeautystudio.com</p>

        <h3>Follow Us</h3>

        <p>
            <a href="https://www.instagram.com"
               target="_blank"
               rel="noopener noreferrer">
                Instagram
            </a>
        </p>

        <p>
            <a href="https://www.facebook.com"
               target="_blank"
               rel="noopener noreferrer">
                Facebook
            </a>
        </p>

    </div>

    <!-- CONTACT FORM -->
    <div class="contact-form">

        <form name="contactForm"
              id="contactForm"
              action="submit_message.php"
              method="POST">

            <h2>Book An Appointment</h2>

            <!-- FULL NAME -->
            <label for="fullname">Full Name</label>

            <input
                type="text"
                id="fullname"
                name="fullname"
                placeholder="Enter your full name"
                maxlength="100"
                required
            >

            <!-- EMAIL -->
            <label for="email">Email Address</label>

            <input
                type="email"
                id="email"
                name="email"
                placeholder="Enter your email"
                maxlength="100"
                required
            >

            <!-- SERVICE -->
            <label for="service">Select a Service</label>

            <select id="service" name="service" required>

                <option value="">Choose a Service</option>

                <option value="Facial Treatment">
                    Facial Treatment
                </option>

                <option value="Professional Makeup">
                    Professional Makeup
                </option>

                <option value="Hair Styling">
                    Hair Styling
                </option>

                <option value="Massage Therapy">
                    Massage Therapy
                </option>

                <option value="Manicure & Pedicure">
                    Manicure & Pedicure
                </option>

                <option value="Eyelash Extensions">
                    Eyelash Extensions
                </option>

            </select>

            <!-- MESSAGE -->
            <label for="message">Your Message</label>

            <textarea
                id="message"
                name="message"
                rows="6"
                maxlength="2000"
                placeholder="Tell us about your appointment request..."
                required></textarea>

            <!-- SUBMIT BUTTON -->
            <button type="submit">
                Send Message
            </button>

        </form>

    </div>

</section>
</main>

<!-- FOOTER -->
<footer>
    <p>
        &copy; 2026 Glow Beauty Studio.
        All Rights Reserved.
    </p>
</footer>

<!-- JAVASCRIPT -->
<script src="script.js"></script>

</body>
</html>
