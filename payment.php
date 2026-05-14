<?php
require_once 'config.php';

$product_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($product_id <= 0) {
    header("Location: index.php");
    exit;
}

// Get product details
$stmt = $conn->prepare("SELECT id, name, price, image_url FROM products WHERE id = ? AND is_active = 1");
$stmt->bind_param("i", $product_id);
$stmt->execute();
$product = $stmt->get_result()->fetch_assoc();

if (!$product) {
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lipa na M-Pesa - Fahari complex</title>
    <link rel="stylesheet" href="site.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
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
    </header>

    <main style="max-width:800px; margin:60px auto; padding:20px;">
        <div style="background:white; border-radius:16px; padding:40px; box-shadow:0 10px 30px rgba(0,0,0,0.1);">

            <!-- Item Being Paid For -->
            <div style="text-align:center; margin-bottom:40px;">
                <img src="<?php echo htmlspecialchars($product['image_url'] ?? 'images/placeholder.jpg'); ?>" 
                     alt="" style="max-height:180px; border-radius:12px; margin-bottom:20px;">
                
                <h2 style="margin:10px 0;"><?php echo htmlspecialchars($product['name']); ?></h2>
                <h3 style="color:rgb(233,111,67); font-size:2.8rem;">
                    KSh <?php echo number_format($product['price'], 0); ?>
                </h3>
            </div>

            <h1 style="color:#0e8b3a; text-align:center; margin-bottom:8px;">LIPA NA M-PESA</h1>
            <p style="text-align:center; font-size:1.3rem; color:#333; margin-bottom:30px;">Buy Goods and Services</p>

            <!-- How to Pay Instructions -->
            <div style="background:#e8f5e9; padding:30px; border-radius:12px; border:2px solid #0e8b3a; margin-bottom:40px;">
                <h2 style="color:#0e8b3a; text-align:center; margin-bottom:20px;">How to Pay</h2>
                <p style="text-align:left; line-height:2.0; font-size:1.1rem; color:#222;">
                    1. Dial <strong>*170#</strong> on your phone<br>
                    2. Select <strong>1</strong> → Lipa na M-Pesa<br>
                    3. Select <strong>4</strong> → Buy Goods and Services<br>
                    4. Enter Till Number: <strong>6980694</strong><br>
                    5. Enter Amount: <strong>KSh <?php echo number_format($product['price'], 0); ?></strong><br>
                    6. Enter your M-Pesa PIN to confirm
                </p>
            </div>

            <form action="process-payment.php" method="POST">
                <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                
                <button type="submit" 
                        style="width:100%; padding:18px; background:#0e8b3a; color:white; border:none; border-radius:10px; font-size:1.35rem; font-weight:bold; cursor:pointer;">
                    I Have Completed the Payment
                </button>
            </form>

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

<?php $conn->close(); ?>