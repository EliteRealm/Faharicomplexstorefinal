<?php

// db_connect.php
$host     = 'localhost';
$dbname   = 'store';
$username = 'root';           
$password = '';               

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password,
        $options
    );
    
    // Optional: confirm connection (remove in production)
    // echo "Connected successfully to database '$dbname'";

} catch (PDOException $e) {
    // In production: log error, show friendly message
    die("Connection failed: " . $e->getMessage());
}

// $pdo is now ready to use in any file that includes this one