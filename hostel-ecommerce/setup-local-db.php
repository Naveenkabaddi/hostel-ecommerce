<?php
// Local Database setup script for XAMPP
$host = '127.0.0.1';
$username = 'root';
$password = '';
$dbname = 'hostel_ecommerce';

try {
    // Connect without selecting database first
    $pdo = new PDO("mysql:host=$host", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Create database if not exists
    $pdo->exec("CREATE DATABASE IF NOT EXISTS $dbname DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    echo "✓ Database '$dbname' created successfully.<br>";
    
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
                echo "✓ Query executed<br>";
            }
        }
        echo "<br><strong>✓ Database setup completed successfully!</strong><br>";
        echo "You can now use the website at: <a href='index.php'>http://localhost:8080/hostel-ecommerce/</a>";
    } else {
        echo "✗ SQL file not found: $sql_file";
    }
    
} catch(PDOException $e) {
    echo "✗ Error: " . $e->getMessage();
}
?>
