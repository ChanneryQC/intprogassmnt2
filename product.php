<?php
require_once 'config/database.php';

$productId = isset($_GET['id']) ? (int)$_GET['id'] : 1;

$stmt = $pdo->prepare('SELECT p.*, c.category_name FROM products p INNER JOIN categories c ON p.category_id = c.category_id WHERE p.product_id = ? LIMIT 1');
$stmt->execute([$productId]);
$product = $stmt->fetch();

if (!$product) {
    $stmt = $pdo->prepare('SELECT p.*, c.category_name FROM products p INNER JOIN categories c ON p.category_id = c.category_id ORDER BY p.product_id ASC LIMIT 1');
    $stmt->execute();
    $product = $stmt->fetch();
}

$isBag = strtolower($product['category_name']) === 'bags';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Zouln | <?php echo htmlspecialchars($product['product_name']); ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Great+Vibes&family=Montserrat:wght@300;400;500&family=Playfair+Display:ital,wght@0,400;0,600;1,400&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/product.css">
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
            <button class="back-btn" onclick="window.location.href='category.php'">&#8592; Back to Collection</button>
        </div>

        <div class="product-wrapper">
            <div class="product-gallery">
                <img id="prodImg" src="assets/images/<?php echo htmlspecialchars($product['image']); ?>" class="product-gallery-img" alt="<?php echo htmlspecialchars($product['product_name']); ?>">
            </div>

            <div class="product-details">
                <p class="product-brand"><?php echo htmlspecialchars($product['category_name']); ?></p>
                <h1 id="prodTitle" class="product-title product-name"><?php echo htmlspecialchars($product['product_name']); ?></h1>
                <p id="prodPrice" class="product-price">$<?php echo number_format((float)$product['price'], 0); ?> USD</p>
                <p id="prodDesc" class="product-description"><?php echo htmlspecialchars($product['description']); ?></p>

                <div class="form-group" id="sizeGroup" <?php echo $isBag ? 'style="display:none;"' : ''; ?>>
                    <label>Size</label>
                    <select id="prodSize" class="luxury-select">
                        <option value="" disabled selected>Select Size</option>
                        <option value="S">S</option>
                        <option value="M">M</option>
                        <option value="L">L</option>
                        <option value="XL">XL</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Quantity</label>
                    <select id="prodQty" class="luxury-select">
                        <option value="1">1</option>
                        <option value="2">2</option>
                        <option value="3">3</option>
                    </select>
                </div>

                <button class="add-bag-btn" onclick="addToCartHandler()">Add to Bag</button>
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
        const currentItem = {
            id: <?php echo (int)$product['product_id']; ?>,
            title: <?php echo json_encode($product['product_name']); ?>,
            price: <?php echo json_encode((float)$product['price']); ?>,
            img: <?php echo json_encode('assets/images/' . $product['image']); ?>,
            isBag: <?php echo $isBag ? 'true' : 'false'; ?>,
            desc: <?php echo json_encode($product['description']); ?>
        };

        function addToCartHandler() {
            let size = "One Size";

            if (currentItem.isBag === false) {
                size = document.getElementById('prodSize').value;
                if (!size) {
                    alert("Please select a size first.");
                    return;
                }
            }

            let qty = parseInt(document.getElementById('prodQty').value) || 1;

            let cart = JSON.parse(localStorage.getItem('zouln_cart')) || [];
            cart.push({
                product_id: currentItem.id,
                title: currentItem.title,
                price: currentItem.price,
                size: size,
                qty: qty,
                image: currentItem.img
            });

            localStorage.setItem('zouln_cart', JSON.stringify(cart));
            window.location.href = 'cart.php';
        }
    </script>
</body>
</html>