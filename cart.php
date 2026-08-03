<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Zouln | Shopping Bag</title>
    <link href="https://fonts.googleapis.com/css2?family=Great+Vibes&family=Montserrat:wght@300;400;500&family=Playfair+Display:ital,wght@0,400;0,600;1,400&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/cart.css">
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
            <li><a href="category.php">Ready to Wear & Bags</a></li>
            <li><a href="about.php">Learn About Us</a></li>
            <li><a href="appointment.php">Make an Appointment</a></li>
            <li><a href="contact.php">Contact</a></li>
        </ul>
    </aside>

    <main class="main-content">
        <div class="back-container">
            <button class="back-btn" onclick="window.history.back()">&#8592; Back</button>
        </div>

        <h1 class="page-header">Your Shopping Bag</h1>

        <div class="cart-container">
            <div id="cartItemsContainer" class="cart-items-wrapper"></div>

            <div id="cartSummary" class="cart-summary-box" style="display: none;">
                <div class="summary-row">
                    <span>Subtotal</span>
                    <span id="cartTotalPrice">$0.00 USD</span>
                </div>
                <div class="summary-row" style="font-size: 13px; color: rgb(102, 102, 102);">
                    <span>Complimentary Shipping</span>
                    <span>Included</span>
                </div>
                <a href="checkout.php" class="checkout-btn">Proceed to Checkout</a>
            </div>
        </div>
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