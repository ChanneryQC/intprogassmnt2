<?php
require_once 'config/database.php';

$stmt = $pdo->query("SELECT * FROM categories ORDER BY category_id ASC");
$categories = $stmt->fetchAll();

$stmt = $pdo->query("SELECT * FROM products ORDER BY category_id ASC, product_id ASC");
$products = $stmt->fetchAll();

$productsByCategory = [];
foreach ($products as $product) {
    $productsByCategory[$product['category_id']][] = $product;
}

$sectionMap = [
    1 => ['id' => 'upperwear-section', 'title' => 'Upperwear'],
    2 => ['id' => 'bottomwear-section', 'title' => 'Bottomwear'],
    3 => ['id' => 'bags-section', 'title' => 'Bags']
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Zouln | The Collection</title>
    <link href="https://fonts.googleapis.com/css2?family=Great+Vibes&family=Montserrat:wght@300;400;500&family=Playfair+Display:ital,wght@0,400;0,600;1,400&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/category.css">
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

        <h1 class="category-page-header">The Collection</h1>
        <p class="category-description">Explore our meticulously tailored silhouettes, crafted with quiet luxury and uncompromising attention to detail. Designed for the modern professional, this collection redefines corporate style.</p>

        <?php foreach ($categories as $category): ?>
            <?php
            $sectionId = isset($sectionMap[$category['category_id']]) ? $sectionMap[$category['category_id']]['id'] : 'category-' . $category['category_id'];
            $sectionTitle = isset($sectionMap[$category['category_id']]) ? $sectionMap[$category['category_id']]['title'] : $category['category_name'];
            $categoryProducts = $productsByCategory[$category['category_id']] ?? [];
            ?>
            <section id="<?php echo htmlspecialchars($sectionId); ?>" class="section-divider">
                <h2 class="sub-category-title"><?php echo htmlspecialchars($sectionTitle); ?></h2>
                <div class="product-catalog-grid">
                    <?php foreach ($categoryProducts as $product): ?>
                        <a href="product.php?id=<?php echo (int)$product['product_id']; ?>" class="catalog-card">
                            <img src="assets/images/<?php echo htmlspecialchars($product['image']); ?>" alt="<?php echo htmlspecialchars($product['product_name']); ?>">
                            <p class="catalog-card-title"><?php echo htmlspecialchars($product['product_name']); ?></p>
                            <p class="catalog-card-price">$<?php echo number_format((float)$product['price'], 0); ?> USD</p>
                        </a>
                    <?php endforeach; ?>
                </div>
            </section>
        <?php endforeach; ?>
    </main>

    <footer class="footer">
        <div class="footer-bottom">
            <h2 class="footer-big-logo">Zouln</h2>
            <p>© 2026 Zouln Haute Couture.</p>
        </div>
    </footer>

    <script src="assets/js/main.js"></script>
</body>
</html>