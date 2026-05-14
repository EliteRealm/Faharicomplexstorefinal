<?php
// This file receives confirmation from Safaricom

$callbackJSONData = file_get_contents('php://input');
$callbackData = json_decode($callbackJSONData, true);

if (isset($callbackData['Body']['stkCallback']['ResultCode']) && $callbackData['Body']['stkCallback']['ResultCode'] == "0") {
    
    $amount = $callbackData['Body']['stkCallback']['CallbackMetadata']['Item'][0]['Value'];
    $mpesaReceiptNumber = $callbackData['Body']['stkCallback']['CallbackMetadata']['Item'][1]['Value'];
    $phone = $callbackData['Body']['stkCallback']['CallbackMetadata']['Item'][4]['Value'];

    // Log successful payment (you can save to database)
    file_put_contents("mpesa_payments.log", date('Y-m-d H:i:s') . " - Success: $mpesaReceiptNumber - Amount: $amount - Phone: $phone\n", FILE_APPEND);
    
    // Here you can update your database (mark order as paid, etc.)
}

http_response_code(200); // Tell Safaricom we received it
echo "Success";
?>