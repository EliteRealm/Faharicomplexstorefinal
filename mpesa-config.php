<?php
// ==================== M-PESA DARAJA API CONFIG ====================

define('MPESA_ENV', 'sandbox'); // change to 'production' when live

// Sandbox Credentials (Testing)
define('MPESA_CONSUMER_KEY', 'MfGdu1chBSydTmqbNMryENjEpfoYDKkh142EidpS3PoPc7Lc');
define('MPESA_CONSUMER_SECRET', 'tafDMkTLmGGdHhA9pnWBVlR1PTLOLWmoEIV2jGA2Owod3MdRQsAylrCq5LXn1LXU');
define('MPESA_SHORTCODE', '174379');           // Sandbox Shortcode
define('MPESA_PASSKEY', 'YOUR_PASSKEY_HERE');  // Lipa Na M-Pesa Passkey

// Production Credentials (Uncomment when going live)
// define('MPESA_SHORTCODE', 'YOUR_LIVE_SHORTCODE');
// define('MPESA_PASSKEY', 'YOUR_LIVE_PASSKEY');

define('MPESA_CALLBACK_URL', 'http://localhost/faharicomplex/mpesa-callback.php');

// Base URLs
if (MPESA_ENV === 'sandbox') {
    define('MPESA_BASE_URL', 'https://sandbox.safaricom.co.ke');
} else {
    define('MPESA_BASE_URL', 'https://api.safaricom.co.ke');
}
?>