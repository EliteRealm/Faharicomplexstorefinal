<?php
session_start();
require_once 'config.php';

$product_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($product_id <= 0) {
    header("Location: index.php");
    exit;
}

// Get product details for confirmation
$stmt = $conn->prepare("SELECT id, name, price FROM products WHERE id = ?");
$stmt->bind_param("i", $product_id);
$stmt->execute();
$result = $stmt->get_result();
$product = $result->fetch_assoc();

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
    <title>Payment Successful - Fahari complex</title>
    <link rel="stylesheet" href="site.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body style="background: rgb(233, 111, 67);">

    <div style="max-width: 600px; margin: 100px auto; background: white; border-radius: 16px; padding: 50px 30px; text-align: center; box-shadow: 0 10px 40px rgba(0,0,0,0.2);">

        <i class="fas fa-check-circle" style="font-size: 6rem; color: #25D366; margin-bottom: 20px;"></i>
        
        <h1 style="color: #155724; margin: 15px 0 10px;">Payment Successful!</h1>
        <p style="font-size: 1.4rem; color: #333;">Thank you for your purchase</p>

        <div style="margin: 35px 0; padding: 25px; background: #f0f8f0; border-radius: 12px;">
            <h2 style="margin:0; color:#222;"><?php echo htmlspecialchars($product['name']); ?></h2>
            <h3 style="color:rgb(233,111,67); font-size: 2.6rem; margin:15px 0;">
                KSh <?php echo number_format($product['price'], 0); ?>
            </h3>
        </div>

        <div style="background:#e8f5e9; padding:20px; border-radius:10px; margin:30px 0; font-size:1.05rem;">
            <strong>Transaction Completed Successfully</strong><br><br>
            You have paid for this item.<br>
            The seller has been notified and will contact you soon.
        </div>

        <div style="margin:40px 0;">
            <a href="index.php" 
               style="display:inline-block; background:rgb(233,111,67); color:white; padding:16px 40px; border-radius:10px; text-decoration:none; font-size:1.2rem; margin:10px;">
                ← Back to Home
            </a>
            
            <a href="product.php?id=<?php echo $product_id; ?>" 
               style="display:inline-block; background:#25D366; color:white; padding:16px 40px; border-radius:10px; text-decoration:none; font-size:1.2rem; margin:10px;">
                View Item
            </a>
        </div>

        <p style="color:#666; margin-top:30px;">
            Thank you for shopping with Fahari Complex ❤️
        </p>
    </div>

</body>
</html>

<?php $conn->close(); ?>