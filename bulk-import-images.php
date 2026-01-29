<?php
require_once 'config.php';  // your database connection

// ── SETTINGS ────────────────────────────────────────────────────────────────
$folder          = 'images/';                   // relative to project root
$allowed_ext     = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
$default_category_slug = 'other';               // fallback category if filename doesn't match
$price_default   = 5000;                        // placeholder – change later
$description_default = 'Pre-loved item in good condition.';

// ── Mapping filename keywords → category slugs (customize this!) ───────────
$category_map = [
    'bed'       => 'furniture',
    'sofa'      => 'furniture',
    'chair'     => 'furniture',
    'table'     => 'furniture',
    'jbl'       => 'electronics',
    'speaker'   => 'electronics',
    'tv'        => 'electronics',
    'phone'     => 'electronics',
    'samsung'   => 'electronics',
    'washing'   => 'appliances',
    'fridge'    => 'appliances',
    'microwave' => 'appliances',
    // add more patterns as needed
];

// ── Start import ────────────────────────────────────────────────────────────
$dir = __DIR__ . '/' . $folder;
$imported = 0;
$skipped  = 0;

if (!is_dir($dir)) {
    die("Folder not found: $folder");
}

$files = scandir($dir);

foreach ($files as $file) {
    if ($file === '.' || $file === '..') continue;

    $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
    if (!in_array($ext, $allowed_ext)) {
        $skipped++;
        continue;
    }

    $filename_clean = pathinfo($file, PATHINFO_FILENAME);
    $name = ucwords(str_replace(['-', '_'], ' ', $filename_clean));

    // Guess category from filename
    $category_slug = $default_category_slug;
    foreach ($category_map as $keyword => $slug) {
        if (stripos($filename_clean, $keyword) !== false) {
            $category_slug = $slug;
            break;
        }
    }

    // Get category_id
    $stmt = $conn->prepare("SELECT id FROM categories WHERE slug = ? LIMIT 1");
    $stmt->bind_param("s", $category_slug);
    $stmt->execute();
    $res = $stmt->get_result();
    $cat = $res->fetch_assoc();

    $category_id = $cat ? $cat['id'] : null;

    if (!$category_id) {
        echo "Skipping $file – category '$category_slug' not found in DB<br>";
        $skipped++;
        continue;
    }

    // Create slug
    $slug_base = strtolower(preg_replace('/[^a-z0-9]+/', '-', $name));
    $slug = $slug_base;
    $counter = 1;
    while (true) {
        $check = $conn->prepare("SELECT 1 FROM products WHERE slug = ?");
        $check->bind_param("s", $slug);
        $check->execute();
        if ($check->get_result()->num_rows === 0) break;
        $slug = $slug_base . '-' . $counter++;
    }

    // Insert
    $image_url = $folder . $file;
    $stmt_insert = $conn->prepare("
        INSERT INTO products 
        (name, slug, category_id, price, short_description, image_url, is_active, created_at)
        VALUES (?, ?, ?, ?, ?, ?, 1, NOW())
    ");
    $stmt_insert->bind_param("ssidss", $name, $slug, $category_id, $price_default, $description_default, $image_url);

    if ($stmt_insert->execute()) {
        $imported++;
        echo "Imported: $name → $image_url<br>";
    } else {
        echo "Failed: $name – " . $conn->error . "<br>";
    }
}

echo "<hr>";
echo "<strong>Finished!</strong><br>";
echo "Imported: $imported items<br>";
echo "Skipped: $skipped files (wrong extension or no category)<br>";
echo "<a href='index.php'>View products</a>";

$conn->close();
?>