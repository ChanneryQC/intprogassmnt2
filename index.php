<?php
require_once 'config/database.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Zouln | Home</title>
    <link href="https://fonts.googleapis.com/css2?family=Great+Vibes&family=Montserrat:wght@300;400;500&family=Playfair+Display:ital,wght@0,400;0,600;1,400&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/home.css">
</head>
<body>

    <nav class="navbar">
        <div class="nav-left">
            <button class="hamburger-btn" onclick="toggleMenu()">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M3 12h18M3 6h18M3 18h18"/></svg>
            </button>
        </div>
        <div class="nav-center">
            <a href="index.php" class="logo">Zouln</a>
        </div>
        <div class="nav-right">
            <a href="cart.php" class="icon-btn"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg></a>
        </div>
    </nav>

    <div class="drawer-overlay" id="drawerOverlay" onclick="toggleMenu()"></div>
    <aside class="side-drawer" id="sideDrawer">
        <button class="close-btn" onclick="toggleMenu()">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
        <ul class="drawer-links">
            <li><a href="index.php">Home</a></li>
            <li><a href="category.php">Our Collections</a></li>
            <li><a href="about.php">Learn About Us</a></li>
            <li><a href="appointment.php">Make an Appointment</a></li>
            <li><a href="contact.php">Contact</a></li>
        </ul>
    </aside>

    <main class="main-content">
        <section class="hero">
            <img src="assets/images/herobg.jpg" class="full-bleed-img" alt="Hero">
            <div class="hero-text-overlay">
                <p class="subtitle">Upcoming Summer Collection</p>
                <h1 class="main-title">Sculpted in Silence</h1>
                <button class="discover-hero-btn" onclick="scrollToCategories()">Discover</button>
            </div>
        </section>

        <div id="categories" class="products-header">
            <h2 class="section-title">Featured</h2>
        </div>

        <section class="category-grid">
            <a href="category.php#upperwear-section" class="card">
                <img src="assets/images/topsthumbnail.jpg" alt="Upperwear">
                <p class="card-title">Upperwear</p>
            </a>
            <a href="category.php#bottomwear-section" class="card">
                <img src="assets/images/pantstumbnail2.jpg" alt="Bottomwear">
                <p class="card-title">Bottomwear</p>
            </a>
            <a href="category.php#bags-section" class="card">
                <img src="assets/images/bagthumb.jpg" alt="Bags">
                <p class="card-title">Bags</p>
            </a>
        </section>

        <section class="editorial-grid">
            <a href="about.php" class="editorial-item">
                <img src="assets/images/aboutus.jpg" alt="Atelier">
                <p class="card-title">Learn About Us</p>
            </a>
            <a href="appointment.php" class="editorial-item">
                <img src="assets/images/appointment.jpg" alt="Appointment">
                <p class="card-title">Book an Appointment</p>
            </a>
        </section>
    </main>

    <footer class="footer">
        <div class="footer-top">
            <div class="newsletter-col">
                <h3>Join the Maison</h3>
                <p>Receive exclusive invitations, early access, and updates.</p>
                <form class="newsletter-form" onsubmit="event.preventDefault()">
                    <input type="email" placeholder="Email Address" required>
                    <button type="submit">→</button>
                </form>
            </div>
            <div class="footer-links-grid">
                <div class="footer-block">
                    <h3>Client Services</h3>
                    <a href="contact.php">Contact Us</a>
                    <a href="#">Shipping & Returns</a>
                </div>
                <div class="footer-block">
                    <h3>The Maison</h3>
                    <a href="about.php">About Zouln</a>
                    <a href="#">Sustainability</a>
                </div>
                <div class="footer-block">
                    <h3>Legal</h3>
                    <a href="#">Privacy Policy</a>
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            <h2 class="footer-big-logo">Zouln</h2>
            <p>© 2026 Zouln Haute Couture.</p>
        </div>
    </footer>

    <script src="assets/js/main.js"></script>
    <script src="assets/js/cart.js"></script>
</body>
</html>