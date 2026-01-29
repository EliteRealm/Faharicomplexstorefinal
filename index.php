<?php
session_start();
include 'config.php';

$category_slug = isset($_GET['category']) ? trim($_GET['category']) : 'all';
$search_query  = isset($_GET['q']) ? trim($_GET['q']) : '';

$sql = "SELECT p.id, p.name, p.slug, p.price, p.short_description, p.image_url, c.name AS category_name
        FROM products p
        LEFT JOIN categories c ON p.category_id = c.id
        WHERE p.is_active = 1";

$params = [];

if ($category_slug !== 'all' && $category_slug !== '') {
    $sql .= " AND c.slug = ?";
    $params[] = $category_slug;
}

if ($search_query !== '') {
    $sql .= " AND (p.name LIKE ? OR p.short_description LIKE ?)";
    $search_term = "%$search_query%";
    $params[] = $search_term;
    $params[] = $search_term;
}

$sql .= " ORDER BY p.created_at DESC LIMIT 36";

$stmt = $conn->prepare($sql);

if ($params) {
    $types = str_repeat('s', count($params));
    $stmt->bind_param($types, ...$params);
}

$stmt->execute();
$result = $stmt->get_result();
$products = $result->fetch_all(MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fahari complex</title>
    <link rel="stylesheet" href="site.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap">
    <link rel="icon" type="image/png" href="images/Fahari complex logo.png">
</head>
<body>
    <header>
        <div id="header-container">
            <div id="logo">
                <img src="images/Fahari complex logo.png" alt="SITE LOGO">
            </div>
            <div id="tittles">
                <h1>Fahari complex</h1>
                <p><i>"Quality is our priority"</i></p>
            </div>
        </div>
        <nav>
            <div id="tab-links">
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <li><a href="sell-item.php">Sell item</a></li>
                    <li><a href="about.html">About Us</a></li>
                    <li><a href="contact.html">Contact Us</a></li>
                </ul>
            </div>
        </nav>
    </header>

    <main>
        <section id="welcome-section">
            <h1>Welcome to Fahari complex</h1>
            <h2>Discover Amazing Deals!</h2>
            <p>Find pre-loved treasures near you.</p>
        </section>

        <section id="search-holder">
            <form action="index.php" method="GET">
                <input type="search" name="q" placeholder="Search for products..." value="<?php echo htmlspecialchars($search_query); ?>">
                <input type="submit" value="Search">
            </form>
        </section>

        <section id="filters-section">
            <div>
                <div id="filter-by-category">
                    <h2>Filter by Category</h2>
                </div>
                <div id="popular-products">
                    <h2>Popular products</h2>
                    <div id="category-buttons">
                        <a href="index.php"><button <?php echo $category_slug === 'all' ? 'class="active"' : ''; ?>>All</button></a>
                        <a href="index.php?category=furniture"><button <?php echo $category_slug === 'furniture' ? 'class="active"' : ''; ?>>Furniture</button></a>
                        <a href="index.php?category=electronics"><button <?php echo $category_slug === 'electronics' ? 'class="active"' : ''; ?>>Electronics</button></a>
                        <a href="index.php?category=clothing"><button <?php echo $category_slug === 'clothing' ? 'class="active"' : ''; ?>>Clothing</button></a>
                        <a href="index.php?category=home-decor"><button <?php echo $category_slug === 'home-decor' ? 'class="active"' : ''; ?>>Home Decor</button></a>
                        <a href="index.php?category=accessories"><button <?php echo $category_slug === 'accessories' ? 'class="active"' : ''; ?>>Accessories</button></a>
                        <a href="index.php?category=appliances"><button <?php echo $category_slug === 'appliances' ? 'class="active"' : ''; ?>>Appliances</button></a>
                    </div>
                </div>
            </div>
        </section>

        <section id="products-section">
            <?php if (empty($products)): ?>
                <p style="text-align:center; padding: 40px; font-size: 1.2em;">No products found. Try a different search or category.</p>
            <?php else: ?>
                <?php foreach ($products as $product): ?>
                    <div class="product-card">
                        <img src="<?php echo htmlspecialchars($product['image_url'] ?? 'images/placeholder.jpg'); ?>" 
                             alt="<?php echo htmlspecialchars($product['name']); ?>">
                        <h3><?php echo htmlspecialchars($product['name']); ?></h3>
                        <p>KSh <?php echo number_format($product['price'], 0); ?></p>
                        <?php if (!empty($product['short_description'])): ?>
                            <p class="short-desc"><?php echo htmlspecialchars(substr($product['short_description'], 0, 60)) . '...'; ?></p>
                        <?php endif; ?>
                        <a href="product.php?id=<?php echo $product['id']; ?>" class="view-btn">View Details</a>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </section>
    </main>

    <footer>
        <div id="footer-container">
            <div>
                <h3>Contact Us</h3>
                <p>Email: info@faharicomplex.com</p>
                <p>Phone: +254 723 882 980</p>
                <p>Address: Mutomo, Kitui</p>
            </div>
            <div>
                <h3>Follow Us</h3>
                <a href="#"><i class="fab fa-facebook-f"></i></a>
                <a href="#"><i class="fab fa-twitter"></i></a>
                <a href="#"><i class="fab fa-instagram"></i></a>
                <a href="#"><i class="fab fa-linkedin-in"></i></a>
            </div>
        </div>
    </footer>
</body>
</html>

<?php
$stmt->close();
$conn->close();
?>
