<?php
require_once 'config.php';

$product_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($product_id <= 0) {
    header("Location: index.php");
    exit;
}

// Get current product
$stmt = $conn->prepare("
    SELECT 
        p.id, p.name, p.slug, p.price, p.short_description, p.image_url,
        p.condition, p.location, p.views,
        c.name AS category_name, c.slug AS category_slug,
        p.created_at
    FROM products p
    LEFT JOIN categories c ON p.category_id = c.id
    WHERE p.id = ? AND p.is_active = 1
    LIMIT 1
");
$stmt->bind_param("i", $product_id);
$stmt->execute();
$result = $stmt->get_result();
$product = $result->fetch_assoc();

if (!$product) {
    header("Location: index.php");
    exit;
}

// Increment views
$conn->query("UPDATE products SET views = views + 1 WHERE id = $product_id");

// WhatsApp message
$whatsapp_message = urlencode(
    "Hello! I'm interested in your item: " . $product['name'] . "\n" .
    "Price: KSh " . number_format($product['price']) . "\n" .
    "Location: " . ($product['location'] ?: 'Nairobi') . "\n" .
    "Link: " . "http://" . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']
);
$whatsapp_link = "https://wa.me/254723882980?text=" . $whatsapp_message; // ← CHANGE TO YOUR NUMBER
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($product['name']); ?> - Fahari complex</title>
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

    <main style="max-width:1200px; margin:50px auto; padding:0 20px;">
        <div style="background:white; border-radius:16px; overflow:hidden; box-shadow:0 10px 30px rgba(0,0,0,0.1);">

            <div style="display:grid; grid-template-columns:1fr 1fr; gap:50px; padding:40px;">
                
                <!-- Left: Image -->
                <div>
                    <img src="<?php echo htmlspecialchars($product['image_url'] ?? 'images/placeholder.jpg'); ?>" 
                         alt="<?php echo htmlspecialchars($product['name']); ?>"
                         style="width:100%; border-radius:12px; box-shadow:0 6px 20px rgba(0,0,0,0.12);">
                </div>

                <!-- Right: Details -->
                <div>
                    <h1 style="margin:0 0 15px 0; font-size:2.6rem; color:#222;">
                        <?php echo htmlspecialchars($product['name']); ?>
                    </h1>

                    <div style="font-size:3rem; font-weight:bold; color:rgb(233,111,67); margin:25px 0;">
                        KSh <?php echo number_format($product['price'], 0); ?>
                    </div>

                    <div style="font-size:1.18rem; line-height:1.75; color:#444; margin:30px 0;">
                        <strong>Description:</strong><br><br>
                        <?php echo nl2br(htmlspecialchars($product['short_description'] ?: 'No detailed description available yet.')); ?>
                    </div>

                    <div style="background:#f8f9fa; padding:25px; border-radius:10px; margin:30px 0; border:1px solid #eee;">
                        <div style="display:grid; grid-template-columns:1fr 1fr; gap:18px; font-size:1.1rem;">
                            <div><strong>Location:</strong> <?php echo htmlspecialchars($product['location'] ?: 'Not specified'); ?></div>
                            <div><strong>Condition:</strong> <?php echo ucfirst($product['condition'] ?? 'Good'); ?></div>
                            <div><strong>Posted on:</strong> <?php echo date('d M Y', strtotime($product['created_at'])); ?></div>
                            <div><strong>Views:</strong> <?php echo number_format($product['views']); ?></div>
                        </div>
                    </div>

                    <!-- WhatsApp Button -->
                    <a href="<?php echo $whatsapp_link; ?>" target="_blank"
                       style="display:flex; align-items:center; justify-content:center; gap:15px; background:#25D366; color:white; padding:18px 45px; border-radius:12px; font-size:1.35rem; font-weight:600; text-decoration:none; margin:30px 0 15px; box-shadow:0 6px 18px rgba(37,213,102,0.3);">
                        <i class="fab fa-whatsapp" style="font-size:2.2rem;"></i>
                        Contact Seller on WhatsApp
                    </a>

                    <!-- New Payment Button -->
<a href="payment.php?id=<?php echo $product['id']; ?>" 
   style="display:flex; align-items:center; justify-content:center; gap:12px; background:rgb(233,111,67); color:white; padding:16px 45px; border-radius:12px; font-size:1.3rem; font-weight:600; text-decoration:none; margin:15px 0 0; box-shadow:0 6px 18px rgba(233,111,67,0.3);">
    <i class="fas fa-credit-card"></i>
    Proceed to Payment (M-Pesa)
</a>
                    </a>
                </div>
            </div>

            <!-- Back button -->
            <div style="text-align:center; padding:35px; background:#f9f9f9;">
                <a href="index.php" style="color:rgb(233,111,67); font-size:1.3rem; text-decoration:none; font-weight:500;">
                    ← Back to all listings
                </a>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer>
        <div id="footer-container">
            <div>
                <h3>Fahari complex</h3>
                <p>© 2025 Fahari complex. All rights reserved.</p>
            </div>
            <div>
                <h3>Follow Us</h3>
                <a href="#"><i class="fab fa-facebook-f"></i></a>
                <a href="#"><i class="fab fa-twitter"></i></a>
                <a href="#"><i class="fab fa-instagram"></i></a>
            </div>
        </div>
    </footer>

</body>
</html>

<?php
$stmt->close();
$conn->close();
?>