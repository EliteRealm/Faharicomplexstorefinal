<?php
session_start();

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $password = trim($_POST['password'] ?? '');

    // Change this password to something strong only you know
    // In real production: use password_hash() and store in database
    if ($password === 'fahariAdmin2025') {  
        $_SESSION['is_admin'] = true;
        header("Location: sell-item.php");
        exit;
    } else {
        $error = "Incorrect password. Try again.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - Fahari complex</title>
    <link rel="stylesheet" href="site.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body style="background: rgb(233, 111, 67);">

    <div style="max-width: 420px; margin: 120px auto; background: white; color: black; padding: 40px; border-radius: 12px; box-shadow: 0 8px 25px rgba(0,0,0,0.2);">
        <h2 style="text-align: center; margin-bottom: 30px;">Admin Access</h2>

        <?php if ($error): ?>
            <p style="color: #d32f2f; text-align: center; margin-bottom: 20px;"><?php echo $error; ?></p>
        <?php endif; ?>

        <form method="POST">
            <input type="password" name="password" placeholder="Enter admin password" required
                   style="width: 100%; padding: 14px; font-size: 1.1rem; border: 1px solid #ccc; border-radius: 6px; margin-bottom: 20px;">
            
            <button type="submit" 
                    style="width: 100%; padding: 14px; background: rgb(233, 111, 67); color: white; border: none; border-radius: 6px; font-size: 1.15rem; cursor: pointer;">
                Login
            </button>
        </form>

        <p style="text-align: center; margin-top: 25px; font-size: 0.95rem;">
            <a href="index.php" style="color: rgb(233, 111, 67);">← Back to Home</a>
        </p>
    </div>

</body>
</html>