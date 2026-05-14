<?php
session_start();
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['product_id'])) {
    header("Location: index.php");
    exit;
}

$product_id = (int)$_POST['product_id'];
$phone      = trim($_POST['phone'] ?? '');

// Get product details
$stmt = $conn->prepare("SELECT id, name, price FROM products WHERE id = ? AND is_active = 1");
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
    <title>Lipa na M-Pesa - Fahari complex</title>
    <link rel="stylesheet" href="site.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body style="background: #f0f0f0;">

    <div style="max-width: 420px; margin: 80px auto; background: white; border-radius: 16px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.15);">

        <!-- M-Pesa Header -->
        <div style="background:#0e8b3a; color:white; padding:18px; text-align:center; font-weight:bold; font-size:1.3rem;">
            LIPA NA M-PESA
        </div>

        <div style="padding:35px 25px; text-align:center;">
            <h2 style="margin:0 0 25px 0; color:#222;">Buy Goods and Services</h2>
            
            <p style="font-size:1.15rem; color:#444;">
                You are about to pay
            </p>
            
            <h1 style="font-size:2.7rem; color:rgb(233,111,67); margin:15px 0;">
                KSh <?php echo number_format($product['price'], 0); ?>
            </h1>
            
            <div style="margin:25px 0; padding:20px; background:#f0f8f0; border-radius:10px;">
                <strong>Till Number:</strong><br>
                <span style="font-size:2rem; color:#0e8b3a; font-weight:bold;">6980694</span><br><br>
                <strong>Business Name:</strong><br>
                <span style="font-size:1.3rem; color:#333;">Cyrus S.K</span>
            </div>

            <p style="color:#555; margin:20px 0;">
                From: <strong><?php echo htmlspecialchars($phone); ?></strong>
            </p>

            <div style="margin:40px 0; padding:15px; background:#f9f9f9; border-radius:8px;">
                <small style="color:#666;">
                    On your phone: Dial <strong>*170#</strong> → Lipa na M-Pesa → Buy Goods and Services<br>
                    Enter Till Number: <strong>6980694</strong>
                </small>
            </div>

            <button onclick="simulatePayment(<?php echo $product_id; ?>)" 
                    style="width:100%; padding:18px; background:#0e8b3a; color:white; border:none; border-radius:10px; font-size:1.25rem; font-weight:bold; cursor:pointer;">
                I Have Paid
            </button>
        </div>
    </div>

    <script>
        function simulatePayment(productId) {
            if (confirm("Confirm payment of KSh <?php echo number_format($product['price'], 0); ?> to Cyrus S.K?")) {
                alert("✅ Payment Confirmed!\n\nThank you for your purchase.");
                setTimeout(() => {
                    window.location.href = "payment-success.php?id=" + productId;
                }, 800);
            }
        }
    </script>

</body>
</html>

<?php $conn->close(); ?>