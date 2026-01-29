<?php

// ==============================================
//          DATABASE CONNECTION CONFIG
// ==============================================

$host     = 'localhost';
$dbname   = 'store';                 // ← change to your actual database name if different
$username = 'root';                  // usually 'root' on localhost / XAMPP
$password = '';                      // usually empty on XAMPP localhost — change if you set one

// ==============================================
//          CONNECT TO DATABASE (MySQLi)
// ==============================================

$conn = new mysqli($host, $username, $password, $dbname);

if ($conn->connect_error) {
    // In production you would log this instead of showing to user
    die("Connection failed: " . $conn->connect_error);
}

// Very important for proper character encoding (emojis, Swahili characters, etc.)
$conn->set_charset("utf8mb4");

// Optional: set timezone to match Kenya (helps with timestamps)
date_default_timezone_set('Africa/Nairobi');

// ==============================================
//          BASIC SITE SETTINGS
// ==============================================

define('SITE_NAME',        'Fahari Complex');
define('SITE_URL',         'http://localhost/fahari');   // ← change to your folder name
define('SITE_EMAIL',       'info@faharicomplex.com');
define('CURRENCY_SYMBOL', 'KSh ');
define('CURRENCY_CODE',    'KES');

// ==============================================
//          IMAGE / UPLOAD SETTINGS
// ==============================================

define('UPLOAD_DIR',       __DIR__ . '/uploads/');
define('UPLOAD_URL',       SITE_URL . '/uploads/');
define('ALLOWED_IMAGE_TYPES', ['jpg', 'jpeg', 'png', 'webp', 'gif']);
define('MAX_UPLOAD_SIZE',  5 * 1024 * 1024);   // 5MB

// Make sure uploads folder exists (you can run this once or create manually)
if (!is_dir(UPLOAD_DIR)) {
    mkdir(UPLOAD_DIR, 0755, true);
}

?>