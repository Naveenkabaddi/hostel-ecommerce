<?php
// Database setup script
$host = 'sql104.infinityfree.com';
$username = 'if0_41858614_hostel_ecommerce';
$password = 'positivenaveen';
$dbname = 'if0_41858614_hostel_ecommerce';

try {
    // Connect without selecting database first
    $pdo = new PDO("mysql:host=$host", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Create database if not exists
    $pdo->exec("CREATE DATABASE IF NOT EXISTS $dbname DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    echo "✓ Database '$dbname' created successfully.\n";
    
    // Now connect to the database
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Read and execute the SQL file
    $sql_file = 'database/database.sql';
    if (file_exists($sql_file)) {
        $sql = file_get_contents($sql_file);
        
        // Split and execute queries (handle multiple statements)
        $queries = array_filter(array_map('trim', explode(';', $sql)));
        
        foreach ($queries as $query) {
            if (!empty($query) && !preg_match('/^--/', $query)) {
                $pdo->exec($query);
            }
        }
        
        echo "✓ Database tables and data imported successfully.\n";
        echo "\n✓ Setup Complete!\n";
        echo "Admin Credentials:\n";
        echo "  Email: admin@hostel.com\n";
        echo "  Password: admin123\n";
    } else {
        echo "✗ database.sql file not found!\n";
    }
    
} catch(PDOException $e) {
    echo "✗ Error: " . $e->getMessage() . "\n";
    die();
}
?>
