<?php
session_start();
require_once 'config.php';
require_once 'mpesa-config.php';

// Get posted data
$product_id = isset($_POST['product_id']) ? (int)$_POST['product_id'] : 0;
$phone = isset($_POST['phone']) ? trim($_POST['phone']) : '';

if ($product_id <= 0 || empty($phone)) {
    $_SESSION['error'] = "Missing product or phone number";
    header("Location: payment.php?id=$product_id");
    exit;
}

// Get product details
$stmt = $conn->prepare("SELECT name, price FROM products WHERE id = ?");
$stmt->bind_param("i", $product_id);
$stmt->execute();
$product = $stmt->get_result()->fetch_assoc();

if (!$product) {
    $_SESSION['error'] = "Product not found";
    header("Location: index.php");
    exit;
}

// Format phone number (ensure it starts with 254)
if (substr($phone, 0, 1) === '0') {
    $phone = '254' . substr($phone, 1);
}

// Generate Access Token
$credentials = base64_encode(MPESA_CONSUMER_KEY . ':' . MPESA_CONSUMER_SECRET);
$curl = curl_init();
curl_setopt($curl, CURLOPT_URL, MPESA_BASE_URL . "/oauth/v1/generate?grant_type=client_credentials");
curl_setopt($curl, CURLOPT_HTTPHEADER, ["Authorization: Basic $credentials"]);
curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
$response = curl_exec($curl);
curl_close($curl);

$json = json_decode($response);
$access_token = $json->access_token ?? '';

// Prepare STK Push
$timestamp = date('YmdHis');
$password = base64_encode(MPESA_SHORTCODE . MPESA_PASSKEY . $timestamp);

$data = [
    "BusinessShortCode" => MPESA_SHORTCODE,
    "Password" => $password,
    "Timestamp" => $timestamp,
    "TransactionType" => "CustomerPayBillOnline",
    "Amount" => round($product['price']),
    "PartyA" => $phone,
    "PartyB" => MPESA_SHORTCODE,
    "PhoneNumber" => $phone,
    "CallBackURL" => MPESA_CALLBACK_URL,
    "AccountReference" => "Fahari_" . $product_id,
    "TransactionDesc" => "Payment for " . $product['name']
];

$curl = curl_init();
curl_setopt($curl, CURLOPT_URL, MPESA_BASE_URL . "/mpesa/stkpush/v1/processrequest");
curl_setopt($curl, CURLOPT_HTTPHEADER, [
    "Authorization: Bearer " . $access_token,
    "Content-Type: application/json"
]);
curl_setopt($curl, CURLOPT_POST, true);
curl_setopt($curl, CURLOPT_POSTFIELDS, json_encode($data));
curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);

$response = curl_exec($curl);
curl_close($curl);

$result = json_decode($response, true);

if (isset($result['ResponseCode']) && $result['ResponseCode'] == "0") {
    $_SESSION['success'] = "Payment request sent to your phone. Please enter your M-Pesa PIN.";
    header("Location: payment-status.php?product_id=$product_id");
} else {
    $_SESSION['error'] = "Failed to initiate payment. Please try again.";
    header("Location: payment.php?id=$product_id");
}
exit;
?>