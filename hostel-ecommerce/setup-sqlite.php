<?php
/**
 * SQLite Database Setup & Migration Script
 * Run once in browser: http://localhost:8080/setup-sqlite.php
 * DELETE this file after running!
 */
$db_path = __DIR__ . '/database/hostel.db';

// Remove old DB if exists to start fresh
if (file_exists($db_path)) {
    unlink($db_path);
}

try {
    $pdo = new PDO("sqlite:" . $db_path);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->exec("PRAGMA foreign_keys = ON");
    $pdo->exec("PRAGMA journal_mode = WAL");

    // ── Schema ────────────────────────────────────────────────────────────────
    $pdo->exec("
        CREATE TABLE users (
            id       INTEGER PRIMARY KEY AUTOINCREMENT,
            name     TEXT NOT NULL,
            email    TEXT NOT NULL UNIQUE,
            password TEXT NOT NULL,
            phone    TEXT,
            room_no  TEXT,
            hostel_name TEXT,
            role     TEXT NOT NULL DEFAULT 'user' CHECK(role IN ('user','admin')),
            created_at TEXT DEFAULT (datetime('now'))
        );

        CREATE TABLE categories (
            id   INTEGER PRIMARY KEY AUTOINCREMENT,
            name TEXT NOT NULL,
            icon TEXT DEFAULT 'fa-box'
        );

        CREATE TABLE products (
            id          INTEGER PRIMARY KEY AUTOINCREMENT,
            user_id     INTEGER NOT NULL,
            category_id INTEGER NOT NULL,
            name        TEXT NOT NULL,
            description TEXT,
            price       REAL NOT NULL,
            image       TEXT DEFAULT 'default-product.png',
            rating      REAL DEFAULT 0.0,
            stock       INTEGER DEFAULT 1,
            created_at  TEXT DEFAULT (datetime('now')),
            FOREIGN KEY (user_id)     REFERENCES users(id)      ON DELETE CASCADE,
            FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE
        );

        CREATE TABLE cart (
            id         INTEGER PRIMARY KEY AUTOINCREMENT,
            user_id    INTEGER NOT NULL,
            product_id INTEGER NOT NULL,
            quantity   INTEGER DEFAULT 1,
            created_at TEXT DEFAULT (datetime('now')),
            FOREIGN KEY (user_id)    REFERENCES users(id)    ON DELETE CASCADE,
            FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
        );

        CREATE TABLE orders (
            id           INTEGER PRIMARY KEY AUTOINCREMENT,
            user_id      INTEGER NOT NULL,
            total_amount REAL NOT NULL,
            status       TEXT NOT NULL DEFAULT 'pending' CHECK(status IN ('pending','confirmed','delivered','cancelled')),
            address      TEXT,
            phone        TEXT,
            created_at   TEXT DEFAULT (datetime('now')),
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
        );

        CREATE TABLE order_items (
            id           INTEGER PRIMARY KEY AUTOINCREMENT,
            order_id     INTEGER NOT NULL,
            product_id   INTEGER NOT NULL,
            product_name TEXT NOT NULL,
            quantity     INTEGER NOT NULL,
            price        REAL NOT NULL,
            FOREIGN KEY (order_id)   REFERENCES orders(id)   ON DELETE CASCADE,
            FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
        );

        CREATE TABLE reviews (
            id         INTEGER PRIMARY KEY AUTOINCREMENT,
            user_id    INTEGER NOT NULL,
            product_id INTEGER NOT NULL,
            rating     INTEGER NOT NULL,
            comment    TEXT,
            created_at TEXT DEFAULT (datetime('now')),
            FOREIGN KEY (user_id)    REFERENCES users(id)    ON DELETE CASCADE,
            FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
        );

        CREATE TABLE wishlist (
            id         INTEGER PRIMARY KEY AUTOINCREMENT,
            user_id    INTEGER NOT NULL,
            product_id INTEGER NOT NULL,
            created_at TEXT DEFAULT (datetime('now')),
            UNIQUE(user_id, product_id),
            FOREIGN KEY (user_id)    REFERENCES users(id)    ON DELETE CASCADE,
            FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
        );

        CREATE TABLE contact_messages (
            id         INTEGER PRIMARY KEY AUTOINCREMENT,
            name       TEXT NOT NULL,
            email      TEXT NOT NULL,
            subject    TEXT,
            message    TEXT NOT NULL,
            created_at TEXT DEFAULT (datetime('now'))
        );
    ");

    // ── Seed Data ─────────────────────────────────────────────────────────────
    // Admin user (password: admin123)
    $pdo->exec("INSERT INTO users (name, email, password, role) VALUES
        ('Admin', 'admin@hostel.com', '\$2y\$10\$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin')");

    // Categories
    $pdo->exec("INSERT INTO categories (name, icon) VALUES
        ('Books',       'fa-book'),
        ('Electronics', 'fa-laptop'),
        ('Stationery',  'fa-pencil-alt'),
        ('Clothes',     'fa-tshirt'),
        ('Snacks',      'fa-utensils')");

    // Products with real internet image URLs
    $products = [
        [1, 'Engineering Mathematics',  'Complete engineering mathematics textbook for first year students', 250.00, 'https://images.unsplash.com/photo-1509228627152-72ae9ae6848d?w=400&q=80', 4.5, 10],
        [1, 'Physics for Scientists',   'University physics textbook with solved examples',                 350.00, 'https://images.unsplash.com/photo-1532012197267-da84d127e765?w=400&q=80', 4.0, 8],
        [2, 'Wireless Bluetooth Earbuds','High quality wireless earbuds with noise cancellation',           1200.00,'https://images.unsplash.com/photo-1590658268037-6bf12165a8df?w=400&q=80', 4.8, 5],
        [2, 'USB Hub 4-Port',           'Compact USB 3.0 hub for laptops',                                 350.00, 'https://images.unsplash.com/photo-1625895197185-efcec01cffe0?w=400&q=80', 4.2, 15],
        [3, 'Notebook Pack (5 pcs)',    'Pack of 5 ruled notebooks, 100 pages each',                       150.00, 'https://images.unsplash.com/photo-1531346878377-a5be20888e57?w=400&q=80', 4.6, 20],
        [3, 'Geometry Box',             'Complete geometry box with all essential tools',                   120.00, 'https://images.unsplash.com/photo-1601979031925-424e53b6caaa?w=400&q=80', 4.3, 12],
        [4, 'Cotton T-Shirt',           'Comfortable cotton t-shirt, available in all sizes',               450.00, 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?w=400&q=80', 4.1, 25],
        [4, 'Hoodie',                   'Premium quality hoodie for winter',                               899.00, 'https://images.unsplash.com/photo-1620799140408-edc6dcb6d633?w=400&q=80', 4.7, 10],
        [5, 'Instant Noodles Pack',     'Pack of 12 instant noodles, assorted flavors',                    240.00, 'https://images.unsplash.com/photo-1612929633738-8fe44f7ec841?w=400&q=80', 4.4, 30],
        [5, 'Energy Drinks (6 pack)',   'Pack of 6 energy drinks for late night study sessions',            300.00, 'https://images.unsplash.com/photo-1527960471264-932f39eb5846?w=400&q=80', 3.9, 20],
    ];

    $stmt = $pdo->prepare("INSERT INTO products (user_id, category_id, name, description, price, image, rating, stock) VALUES (1, ?, ?, ?, ?, ?, ?, ?)");
    foreach ($products as $p) {
        $stmt->execute($p);
    }

    $size = round(filesize($db_path) / 1024, 1);
    echo "<style>body{font-family:sans-serif;max-width:600px;margin:40px auto;padding:20px;}</style>";
    echo "<h2 style='color:green;'>✅ SQLite database created successfully!</h2>";
    echo "<table border='1' cellpadding='8' style='border-collapse:collapse;width:100%;'>";
    echo "<tr><td><b>DB File</b></td><td>$db_path</td></tr>";
    echo "<tr><td><b>Size</b></td><td>{$size} KB</td></tr>";
    echo "<tr><td><b>Tables</b></td><td>users, categories, products, cart, orders, order_items, reviews, wishlist, contact_messages</td></tr>";
    echo "<tr><td><b>Products</b></td><td>" . count($products) . " inserted with real internet images</td></tr>";
    echo "</table>";
    echo "<br><a href='index.php' style='background:#6c63ff;color:#fff;padding:10px 24px;border-radius:8px;text-decoration:none;'>→ Go to Homepage</a>";
    echo "<p style='color:#888;margin-top:20px;font-size:0.9rem;'><strong>Delete this file after use:</strong> setup-sqlite.php</p>";

} catch (Exception $e) {
    echo "<h2 style='color:red;'>❌ Error: " . $e->getMessage() . "</h2>";
}
?>
