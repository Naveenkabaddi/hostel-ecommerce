<?php
require_once 'includes/config.php';

$fixes = [
    'USB Hub 4-Port' => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=400&q=80',
    'Geometry Box'   => 'https://images.unsplash.com/photo-1596496050827-8299e0220de1?w=400&q=80',
];

echo "<style>body{font-family:sans-serif;max-width:700px;margin:40px auto;padding:20px;}</style>";
echo "<h2 style='color:green;'>🔧 Fixing Images...</h2>";

foreach ($fixes as $name => $url) {
    $stmt = $pdo->prepare("UPDATE products SET image = ? WHERE name = ?");
    $stmt->execute([$url, $name]);
    $rows = $stmt->rowCount();
    echo "<div style='margin:16px 0;padding:16px;border:1px solid #ddd;border-radius:8px;'>";
    echo "<strong>$name</strong> — $rows row(s) updated<br>";
    echo "<img src='$url' style='width:200px;height:150px;object-fit:cover;border-radius:6px;margin-top:8px;'>";
    echo "</div>";
}

echo "<br><a href='index.php' style='background:#6c63ff;color:#fff;padding:10px 24px;border-radius:8px;text-decoration:none;'>→ View Homepage</a>";
echo "<p style='color:#888;margin-top:16px;font-size:0.85rem;'>Delete this file after use.</p>";
?>
