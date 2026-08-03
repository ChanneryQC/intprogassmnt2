<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Zouln | About Us</title>
    <link href="https://fonts.googleapis.com/css2?family=Great+Vibes&family=Montserrat:wght@300;400;500&family=Playfair+Display:ital,wght@0,400;0,600;1,400&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/about.css">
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
            <li><a href="category.php">Our Collection</a></li>
            <li><a href="about.php">Learn About Us</a></li>
            <li><a href="appointment.php">Make an Appointment</a></li>
            <li><a href="contact.php">Contact</a></li>
        </ul>
    </aside>

    <main class="main-content">
        <div class="back-container">
            <button class="back-btn" onclick="window.history.back()">&#8592; Back</button>
        </div>

        <section class="about-hero">
            <h1 class="page-header" style="padding-bottom: 0;">The House of Zouln</h1>
            <p style="font-size: 16px; color: rgb(102, 102, 102); margin-top: 16px; letter-spacing: 0.1em; text-transform: uppercase;">Sculpted in Silence</p>
            <img src="assets/images/aboutuszouln.jpg" alt="Zouln Atelier" class="about-hero-img">
        </section>

        <section class="about-story-section">
            <h2>Our Philosophy</h2>
            <p>Founded on the principles of quiet luxury and uncompromising craftsmanship, Zouln redefines haute couture through minimalist architecture and precise tailoring. Every silhouette is conceived as a study in form, proportion, and emotional resonance, created for individuals who command presence without uttering a sound.</p>
        </section>

        <section class="atelier-grid">
            <img src="assets/images/abtus2.jpg" alt="Atelier Craftsmanship">
            <div class="atelier-text">
                <h3>Uncompromising Detail</h3>
                <p>Brought to life in our exclusive Parisian atelier, every garment marries old-world craftsmanship with modern executive vision. From rare organic wools and structured nappa leathers to the final hand-stitched hem, our artisans meticulously craft each piece for effortless boardroom prestige.</p>
            </div>
        </section>

        <section class="atelier-grid">
            <div class="atelier-text">
                <h3>Vicuña: The Gold of the Andes</h3>
                <p>Historically reserved for Incan royalty and known as the "Fabric of the Gods," Vicuña is the rarest and most expensive animal fiber in the world, imported directly from the high alpine altitudes of Peru. Because a wild Vicuña yields only a tiny fraction of fleece every few years, this ultra-fine wool is fiercely coveted for its miraculous softness and exceptional insulation that easily surpasses the highest-grade cashmere. Vicuña provides a breathtakingly soft drape and virtually weightless warmth, offering the discerning executive the ultimate expression of quiet, undeniable power.</p>
            </div>
            <img src="assets/images/vicunawool.jpg" alt="Collection Detail">
        </section>

        <section class="additional-gallery">
            <div class="gallery-center-layout">
                <img src="assets/images/lotussilk.jpg" alt="Lotus Silk Archive" onerror="this.src='assets/images/lotus-silk.jpg'">
                <h3>The Lotus Silk Archive</h3>
                <p>For our foundational pieces, we utilize Lotus silk, an extraordinarily rare and labor intensive textile imported from the serene lakes of Myanmar. Extracted entirely by hand from the microscopic inner fibers of the lotus flower stem, it requires tens of thousands of stems and weeks of meticulous artisanal labor to weave just a single meter of fabric. The resulting textile is a wearable masterpiece phenomenally breathable, naturally wrinkle resistant, and possessing a texture that marries the crispness of vintage linen with the softness of raw silk. Worn as a fluid dress shirt beneath a tailored suit, Lotus silk delivers an impossibly luxurious, second skin comfort that elevates modern boardroom attire.</p>
            </div>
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