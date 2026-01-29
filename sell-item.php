<?php
session_start();
require_once 'config.php';

// Block access if not logged in as admin
if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true) {
    header("Location: index.php");
    exit;
}

$errors = [];
$success = '';

// Handle form submission (add new item)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['item-name'])) {
    $name        = trim($_POST['item-name'] ?? '');
    $description = trim($_POST['item-description'] ?? '');
    $price       = floatval($_POST['item-price'] ?? 0);
    $category_slug = trim($_POST['item-category'] ?? '');

    if (empty($name))               $errors[] = "Item name is required.";
    if (empty($description))        $errors[] = "Description is required.";
    if ($price <= 0)                $errors[] = "Price must be greater than 0.";
    if (empty($category_slug))      $errors[] = "Please select a category.";

    $image_url = null;
    if (!empty($_FILES['item-image']['name'])) {
        $file = $_FILES['item-image'];
        $ext  = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

        if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'gif'])) {
            $errors[] = "Only JPG, JPEG, PNG, WEBP, GIF files are allowed.";
        }
        if ($file['size'] > MAX_UPLOAD_SIZE) {
            $errors[] = "Image file is too large (max 5MB).";
        }

        if (empty($errors)) {
            $filename = time() . '_' . uniqid() . '.' . $ext;
            $target   = UPLOAD_DIR . $filename;

            if (move_uploaded_file($file['tmp_name'], $target)) {
                $image_url = 'uploads/' . $filename;
            } else {
                $errors[] = "Failed to upload image. Check folder permissions.";
            }
        }
    } else {
        $errors[] = "Please upload an image.";
    }

    if (empty($errors)) {
        $stmt = $conn->prepare("SELECT id FROM categories WHERE slug = ? LIMIT 1");
        $stmt->bind_param("s", $category_slug);
        $stmt->execute();
        $result = $stmt->get_result();
        $cat = $result->fetch_assoc();

        if (!$cat) {
            $errors[] = "Selected category not found.";
        } else {
            $category_id = $cat['id'];

            $slug = strtolower(preg_replace('/[^a-z0-9]+/i', '-', $name));
            $slug = trim($slug, '-');

            $base_slug = $slug;
            $counter = 1;
            while (true) {
                $check = $conn->prepare("SELECT id FROM products WHERE slug = ?");
                $check->bind_param("s", $slug);
                $check->execute();
                if ($check->get_result()->num_rows === 0) break;
                $slug = $base_slug . '-' . $counter++;
            }

            $stmt = $conn->prepare("
                INSERT INTO products 
                (name, slug, category_id, price, short_description, image_url, is_active) 
                VALUES (?, ?, ?, ?, ?, ?, 1)
            ");
            $stmt->bind_param("ssidss", $name, $slug, $category_id, $price, $description, $image_url);

            if ($stmt->execute()) {
                $success = "Item posted successfully! <a href='index.php'>View all items</a>";
            } else {
                $errors[] = "Database error: " . $conn->error;
            }
        }
    }
}

// Handle delete request
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_item'])) {
    $item_id = (int)$_POST['item_id'];

    // Delete image file if exists
    $stmt_img = $conn->prepare("SELECT image_url FROM products WHERE id = ?");
    $stmt_img->bind_param("i", $item_id);
    $stmt_img->execute();
    $img_result = $stmt_img->get_result();
    if ($img_row = $img_result->fetch_assoc()) {
        $image_path = $img_row['image_url'];
        if ($image_path && file_exists($image_path)) {
            unlink($image_path);
        }
    }

    // Delete from database
    $stmt_del = $conn->prepare("DELETE FROM products WHERE id = ?");
    $stmt_del->bind_param("i", $item_id);
    $stmt_del->execute();

    // Refresh page
    header("Location: sell-item.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fahari complex - Sell Item</title>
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
                    <!-- Sell item link hidden from public - only admin can access this page -->
                    <li><a href="about.html">About Us</a></li>
                    <li><a href="contact.html">Contact Us</a></li>
                </ul>
            </div>
        </nav>
    </header>

    <main>
        <section id="sell-item-section">
            <h1>Sell Your Item</h1>

            <?php if ($success): ?>
                <div style="background:#d4edda; color:#155724; padding:15px; margin:20px 0; border-radius:5px;">
                    <?php echo $success; ?>
                </div>
            <?php endif; ?>

            <?php if (!empty($errors)): ?>
                <div style="background:#f8d7da; color:#721c24; padding:15px; margin:20px 0; border-radius:5px;">
                    <ul style="margin:0; padding-left:20px;">
                        <?php foreach ($errors as $err): ?>
                            <li><?php echo htmlspecialchars($err); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form id="sell-item-form" method="POST" enctype="multipart/form-data">
                <label for="item-name">Item Name:</label>
                <input type="text" id="item-name" name="item-name" required value="<?php echo isset($_POST['item-name']) ? htmlspecialchars($_POST['item-name']) : ''; ?>">

                <label for="item-description">Item Description:</label>
                <textarea id="item-description" name="item-description" required><?php echo isset($_POST['item-description']) ? htmlspecialchars($_POST['item-description']) : ''; ?></textarea>

                <label for="item-price">Item Price (Ksh):</label>
                <input type="number" id="item-price" name="item-price" min="1" step="1" required value="<?php echo isset($_POST['item-price']) ? htmlspecialchars($_POST['item-price']) : ''; ?>">

                <label for="item-category">Item Category:</label>
                <select id="item-category" name="item-category" required>
                    <option value="">Select a category</option>
                    <?php
                    $result = $conn->query("SELECT slug, name FROM categories WHERE is_active = 1 ORDER BY name");
                    while ($row = $result->fetch_assoc()) {
                        $selected = (isset($_POST['item-category']) && $_POST['item-category'] === $row['slug']) ? 'selected' : '';
                        echo "<option value=\"{$row['slug']}\" $selected>" . htmlspecialchars($row['name']) . "</option>";
                    }
                    ?>
                </select>

                <label for="item-image">Upload Item Image:</label>
                <input type="file" id="item-image" name="item-image" accept="image/*" required>

                <input type="submit" value="Submit Item for Sale">
            </form>

            <!-- Your Listed Items Table -->
            <hr style="margin: 50px 0 30px; border-color:#ddd;">

            <h2 style="text-align:center; color:#333;">Your Listed Items</h2>

            <?php
            $items_result = $conn->query("
                SELECT id, name, price, image_url, is_available
                FROM products
                ORDER BY created_at DESC
            ");

            if ($items_result->num_rows > 0):
            ?>
                <div style="overflow-x:auto; margin-top:20px;">
                    <table style="width:100%; border-collapse:collapse; font-size:0.95rem;">
                        <thead>
                            <tr style="background:#f5f5f5;">
                                <th style="padding:12px; border:1px solid #ddd;">Image</th>
                                <th style="padding:12px; border:1px solid #ddd;">Name</th>
                                <th style="padding:12px; border:1px solid #ddd;">Price</th>
                                <th style="padding:12px; border:1px solid #ddd;">Status</th>
                                <th style="padding:12px; border:1px solid #ddd;">Delete</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($item = $items_result->fetch_assoc()): ?>
                                <tr>
                                    <td style="padding:12px; border:1px solid #ddd; text-align:center;">
                                        <?php if ($item['image_url']): ?>
                                            <img src="<?php echo htmlspecialchars($item['image_url']); ?>" alt="" style="max-height:60px; border-radius:4px;">
                                        <?php else: ?>
                                            No image
                                        <?php endif; ?>
                                    </td>
                                    <td style="padding:12px; border:1px solid #ddd;"><?php echo htmlspecialchars($item['name']); ?></td>
                                    <td style="padding:12px; border:1px solid #ddd;">KSh <?php echo number_format($item['price']); ?></td>
                                    <td style="padding:12px; border:1px solid #ddd; text-align:center;">
                                        <?php echo $item['is_available'] ? '<span style="color:green;">Available</span>' : '<span style="color:red;">Sold/Out</span>'; ?>
                                    </td>
                                    <td style="padding:12px; border:1px solid #ddd; text-align:center;">
                                        <form method="POST" style="display:inline;" 
                                              onsubmit="return confirm('Are you sure you want to PERMANENTLY delete this item? This cannot be undone.');">
                                            <input type="hidden" name="item_id" value="<?php echo $item['id']; ?>">
                                            <button type="submit" name="delete_item" 
                                                    style="background:#c62828; color:white; border:none; padding:8px 16px; border-radius:5px; cursor:pointer;">
                                                Delete
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <p style="text-align:center; color:#777; margin:40px 0;">No items listed yet.</p>
            <?php endif; ?>

            <!-- Logout link moved here – above footer -->
            <div style="text-align:center; margin:50px 0 60px;">
                <a href="logout.php" 
                   style="display:inline-block; background:#d32f2f; color:white; padding:14px 40px; border-radius:8px; font-size:1.2rem; font-weight:bold; text-decoration:none; box-shadow:0 4px 12px rgba(0,0,0,0.2); transition:all 0.3s;">
                    Logout Admin Session
                </a>
            </div>

        </section>
    </main>

    <footer>
        <div id="footer-container">
            <div>
                <h3>Fahari complex</h3>
                <p>© 2025 Fahari complex. All rights reserved.</p>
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

<?php $conn->close(); ?>