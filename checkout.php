<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Zouln | Secure Checkout</title>
    <link href="https://fonts.googleapis.com/css2?family=Great+Vibes&family=Montserrat:wght@300;400;500&family=Playfair+Display:ital,wght@0,400;0,600;1,400&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/checkout.css">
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
        <div class="back-container" style="padding-bottom: 32px;">
            <button class="back-btn" onclick="window.location.href='cart.php'">&#8592; Back to Bag</button>
        </div>

        <h1 class="page-header" style="margin-bottom: 32px;">Secure Checkout</h1>

        <div class="checkout-wrapper">
            <div class="checkout-form-section">
                <form id="checkoutForm" onsubmit="handleCheckout(event)">
                    <h2>Contact Information</h2>
                    <div class="checkout-grid full-width" style="margin-bottom: 48px;">
                        <input type="email" class="checkout-input" placeholder="Email Address" required>
                    </div>

                    <h2>Shipping Address</h2>
                    <div class="checkout-grid">
                        <input type="text" class="checkout-input" placeholder="First Name" required>
                        <input type="text" class="checkout-input" placeholder="Last Name" required>
                    </div>
                    <div class="checkout-grid full-width">
                        <input type="text" class="checkout-input" placeholder="Street Address" required>
                        <input type="text" class="checkout-input" placeholder="Apartment, suite, etc. (optional)">
                    </div>
                    <div class="checkout-grid">
                        <input type="text" class="checkout-input" placeholder="City" required>
                        <input type="text" class="checkout-input" placeholder="State / Province" required>
                    </div>
                    <div class="checkout-grid">
                        <input type="text" class="checkout-input" placeholder="Postal Code" required>
                        <input type="text" class="checkout-input" placeholder="Country" required>
                    </div>

                    <h2>Payment Details</h2>
                    <div class="checkout-grid full-width">
                        <input type="text" class="checkout-input" placeholder="Card Number" required maxlength="16">
                    </div>
                    <div class="checkout-grid">
                        <input type="text" class="checkout-input" placeholder="Expiration Date (MM/YY)" required>
                        <input type="text" class="checkout-input" placeholder="Security Code (CVV)" required maxlength="4">
                    </div>
                    <div class="checkout-grid full-width">
                        <input type="text" class="checkout-input" placeholder="Name on Card" required>
                    </div>

                    <button type="submit" class="place-order-btn">Place Order</button>
                </form>
            </div>

            <div class="order-summary-box">
                <h3>Order Summary</h3>

                <div class="summary-items" id="checkoutItemsContainer"></div>

                <div class="summary-totals-row">
                    <span>Subtotal</span>
                    <span id="checkoutSubtotal">$0 USD</span>
                </div>
                <div class="summary-totals-row">
                    <span>Shipping</span>
                    <span>Complimentary</span>
                </div>

                <div class="summary-final-total">
                    <span>Total</span>
                    <span id="checkoutTotal">$0 USD</span>
                </div>
            </div>
        </div>
    </main>

    <footer class="footer">
        <div class="footer-bottom">
            <h2 class="footer-big-logo">Zouln</h2>
            <p>© 2026 Zouln Haute Couture.</p>
        </div>
    </footer>

    <script src="assets/js/main.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', loadCheckoutSummary);

        function loadCheckoutSummary() {
            let cart = JSON.parse(localStorage.getItem('zouln_cart')) || [];
            let container = document.getElementById('checkoutItemsContainer');
            let subtotalText = document.getElementById('checkoutSubtotal');
            let totalText = document.getElementById('checkoutTotal');

            if (cart.length === 0) {
                alert("Your bag is empty. Let's find something beautiful for you.");
                window.location.href = 'category.php';
                return;
            }

            let currentTotal = 0;
            container.innerHTML = '';

            cart.forEach(item => {
                let itemTotal = item.price * item.qty;
                currentTotal += itemTotal;

                container.innerHTML += `
                    <div class="summary-item-row">
                        <img src="${item.image}" class="summary-item-img" alt="${item.title}">
                        <div class="summary-item-details">
                            <h4 class="summary-item-title">${item.title}</h4>
                            <p class="summary-item-meta">Size: ${item.size} | Qty: ${item.qty}</p>
                            <p class="summary-item-meta" style="color: #000; margin-top: 4px;">$${itemTotal.toLocaleString()} USD</p>
                        </div>
                    </div>
                `;
            });

            let formattedTotal = '$' + currentTotal.toLocaleString() + ' USD';
            subtotalText.innerText = formattedTotal;
            totalText.innerText = formattedTotal;
        }

        function handleCheckout(event) {
            event.preventDefault();
            alert("Payment Successful.\n\nThank you for choosing Zouln. You will receive an email confirmation containing your order details shortly.");
            localStorage.removeItem('zouln_cart');
            window.location.href = 'index.php';
        }
    </script>
</body>
</html>