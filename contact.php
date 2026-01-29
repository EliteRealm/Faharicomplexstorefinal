<?php
// Optional: basic form handling (you can expand later with email sending)
$success = false;
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = trim($_POST['name'] ?? '');
    $email   = trim($_POST['email'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if (empty($name))     $errors[] = "Name is required.";
    if (empty($email))    $errors[] = "Email is required.";
    if (empty($message))  $errors[] = "Message is required.";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Please enter a valid email address.";
    }

    if (empty($errors)) {
        // Here you would normally send email using mail() or PHPMailer
        // For now we just show success
        $success = true;
        // Optional: reset form
        $_POST = [];
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - Fahari complex</title>
    <link rel="stylesheet" href="site.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap">
    <link rel="icon" type="image/png" href="images/Fahari complex logo.png">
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
        <nav>
            <div id="tab-links">
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <li><a href="sell-item.php">Sell item</a></li>
                    <li><a href="about.html">About Us</a></li>
                    <li><a href="contact.php">Contact Us</a></li>
                </ul>
            </div>
        </nav>
    </header>

    <main>
        <section id="contact-section">
            <h1>Contact Us</h1>
            <p>If you have any questions, feedback, or inquiries, please feel free to reach out to us using the contact information below:</p>

            <h2>Email:</h2>
            <p>
                <a href="mailto:contact@faharicomplex.com">contact@faharicomplex.com</a>
            </p>

            <h2>Phone:</h2>
            <p>
                <a href="tel:+254700123456">+254 700 123456</a>
            </p>

            <h2>Address:</h2>
            <p>123 Fahari Street, Nairobi, Kenya</p>

            <h2>Business Hours:</h2>
            <p>Monday - Friday: 9:00 AM - 6:00 PM</p>
            <p>Saturday: 10:00 AM - 4:00 PM</p>
            <p>Sunday: Closed</p>

            <h2>Follow Us:</h2>
            <p>
                <a href="https://www.facebook.com/faharicomplex" target="_blank">Facebook</a> |
                <a href="https://www.twitter.com/faharicomplex" target="_blank">Twitter</a> |
                <a href="https://www.instagram.com/faharicomplex" target="_blank">Instagram</a>
            </p>

            <!-- Optional: Quick contact form -->
            <div style="margin-top: 50px;">
                <h2>Send us a Message</h2>

                <?php if ($success): ?>
                    <div style="background:#d4edda; color:#155724; padding:20px; border-radius:8px; margin:20px 0;">
                        Thank you! Your message has been sent. We'll get back to you soon.
                    </div>
                <?php endif; ?>

                <?php if (!empty($errors)): ?>
                    <div style="background:#f8d7da; color:#721c24; padding:15px; border-radius:8px; margin:20px 0;">
                        <ul style="margin:0; padding-left:20px;">
                            <?php foreach ($errors as $err): ?>
                                <li><?php echo htmlspecialchars($err); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form method="POST" style="max-width:600px; margin:0 auto;">
                    <label for="name">Your Name:</label>
                    <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>" required>

                    <label for="email">Your Email:</label>
                    <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" required>

                    <label for="message">Message:</label>
                    <textarea id="message" name="message" rows="6" required><?php echo htmlspecialchars($_POST['message'] ?? ''); ?></textarea>

                    <button type="submit" style="background:var(--primary); color:white; padding:12px 30px; border:none; border-radius:6px; cursor:pointer; font-size:1.1rem;">
                        Send Message
                    </button>
                </form>
            </div>
        </section>
    </main>

    <footer>
        <div id="footer-container">
            <div>
                <h3>Fahari complex</h3>
                <p>&copy; 2025 Fahari complex. All rights reserved.</p>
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