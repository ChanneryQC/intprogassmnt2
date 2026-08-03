<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Zouln | Private Appointments</title>
    <link href="https://fonts.googleapis.com/css2?family=Great+Vibes&family=Montserrat:wght@300;400;500&family=Playfair+Display:ital,wght@0,400;0,600;1,400&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .appointment-form select, .appointment-form textarea {
            width: 100%;
            padding: 16px;
            border: 1px solid rgb(221, 221, 221);
            font-family: 'Montserrat', sans-serif;
            font-size: 14px;
            outline: none;
            background: rgb(255, 255, 255);
            appearance: none;
            border-radius: 0;
        }
        .appointment-form select:focus, .appointment-form textarea:focus {
            border-color: rgb(0, 0, 0);
        }
        .appointment-form textarea {
            resize: vertical;
            min-height: 120px;
        }
    </style>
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

        <h1 class="page-header">Private Fitting</h1>

        <div class="form-container">
            <p style="text-align: center; color: rgb(102, 102, 102); font-size: 15px; margin-bottom: 48px; line-height: 1.6;">
                Book a one on one session at our atelier. Experience personalized styling and bespoke measurements tailored to your exact silhouette.
            </p>

            <form class="appointment-form" onsubmit="event.preventDefault(); alert('Thank you. A Maison representative will contact you shortly to confirm your appointment.');">
                <input type="text" placeholder="Full Name" required>
                <input type="email" placeholder="Email Address" required>
                <input type="tel" placeholder="Phone Number" required>

                <select required>
                    <option value="" disabled selected>Select Boutique Location</option>
                    <option value="paris">Paris - Avenue Montaigne</option>
                    <option value="new-york">New York - Madison Ave, Upper East Side</option>
                    <option value="london">London - New Bond Street</option>
                    <option value="milan">Rome - Via dei Condotti</option>
                    <option value="dubai">Dubai - Fashion Avenue</option>
                    <option value="miami">Miami - Design District</option>
                    <option value="kuala-lumpur">Kuala Lumpur - The Starhill</option>
                </select>

                <select required>
                    <option value="" disabled selected>Select Appointment Type</option>
                    <option value="fitting">Bespoke Fitting</option>
                    <option value="styling">Personal Styling Session</option>
                    <option value="bridal">Bridal Consultation</option>
                </select>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 24px;">
                    <input type="date" required style="color: rgb(102, 102, 102);">
                    <input type="time" required style="color: rgb(102, 102, 102);">
                </div>

                <textarea placeholder="Any specific requests or measurements? (Optional)"></textarea>

                <button type="submit" class="submit-btn">Request Appointment</button>
            </form>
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