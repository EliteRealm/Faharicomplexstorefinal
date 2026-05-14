<?php
session_start();
require_once 'config.php';

$product_id = isset($_GET['product_id']) ? (int)$_GET['product_id'] : 0;

if ($product_id <= 0) {
    header("Location: index.php");
    exit;
}

// Get product details
$stmt = $conn->prepare("SELECT id, name, price FROM products WHERE id = ?");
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
    <title>Waiting for Payment - Fahari complex</title>
    <link rel="stylesheet" href="site.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .loader {
            border: 6px solid #f3f3f3;
            border-top: 6px solid rgb(233, 111, 67);
            border-radius: 50%;
            width: 60px;
            height: 60px;
            animation: spin 1.2s linear infinite;
            margin: 30px auto;
        }
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
    </style>
</head>
<body style="background: rgb(233, 111, 67);">

    <div style="max-width: 600px; margin: 100px auto; background: white; border-radius: 16px; padding: 50px 30px; text-align: center; box-shadow: 0 10px 30px rgba(0,0,0,0.15);">

        <div class="loader"></div>

        <h2 style="color:#222;">Waiting for Payment Confirmation</h2>
        <p style="font-size:1.2rem; color:#555; margin:20px 0;">
            Please complete the payment on your phone by entering your M-Pesa PIN.
        </p>

        <div style="background:#f8f9fa; padding:25px; border-radius:12px; margin:30px 0;">
            <strong>Item:</strong> <?php echo htmlspecialchars($product['name']); ?><br>
            <strong>Amount:</strong> <span style="color:rgb(233,111,67); font-size:1.4rem;">KSh <?php echo number_format($product['price'], 0); ?></span>
        </div>

        <p style="color:#666; margin:25px 0;">
            This page will automatically update once payment is confirmed.
        </p>

        <!-- Manual Confirmation Button -->
        <button onclick="manualConfirm(<?php echo $product_id; ?>)" 
                style="background:#25D366; color:white; border:none; padding:14px 35px; border-radius:8px; font-size:1.1rem; cursor:pointer;">
            I Have Completed Payment
        </button>

        <p style="margin-top:40px; color:#999; font-size:0.9rem;">
            You can close this page if you have already paid.
        </p>
    </div>

    <script>
        // Auto refresh every 5 seconds
        setTimeout(() => {
            location.reload();
        }, 5000);

        function manualConfirm(productId) {
            if (confirm("Have you completed the M-Pesa payment?")) {
                window.location.href = "payment-success.php?id=" + productId;
            }
        }
    </script>

</body>
</html>

<?php $conn->close(); ?>