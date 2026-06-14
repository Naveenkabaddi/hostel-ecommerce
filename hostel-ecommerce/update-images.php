<?php
require_once 'includes/config.php';

// Update hoodie with a verified working Unsplash URL
$url = 'https://images.unsplash.com/photo-1620799140408-edc6dcb6d633?w=400&q=80';

$stmt = $pdo->prepare("UPDATE products SET image = ? WHERE name = 'Hoodie'");
$stmt->execute([$url]);
$count = $stmt->rowCount();

echo "<h2 style='font-family:sans-serif;color:green;'>✅ Hoodie image updated ($count row).</h2>";
echo "<p style='font-family:sans-serif;'>Preview: <img src='$url' style='width:200px;border-radius:8px;display:block;margin-top:10px;'></p>";
echo "<p style='font-family:sans-serif;'><a href='index.php'>← Back to homepage</a> | <strong>Delete this file after use.</strong></p>";
?>
