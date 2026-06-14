<?php
$configPath = __DIR__ . '/includes/config.php';
$message = '';
$errors = [];
$default = [
    'db_host' => '127.0.0.1',
    'db_name' => 'hostel_ecommerce',
    'db_user' => 'root',
    'db_pass' => 'naveen143',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $host = trim($_POST['db_host'] ?? $default['db_host']);
    $dbname = trim($_POST['db_name'] ?? $default['db_name']);
    $username = trim($_POST['db_user'] ?? $default['db_user']);
    $password = trim($_POST['db_pass'] ?? $default['db_pass']);

    if ($host === '') {
        $errors[] = 'Database host is required.';
    }
    if ($dbname === '') {
        $errors[] = 'Database name is required.';
    }
    if ($username === '') {
        $errors[] = 'Database username is required.';
    }

    if (empty($errors)) {
        $configContents = "<?php\nsession_start();\n\n";
        $configContents .= "\$host = '" . addslashes($host) . "';\n";
        $configContents .= "\$dbname = '" . addslashes($dbname) . "';\n";
        $configContents .= "\$username = '" . addslashes($username) . "';\n";
        $configContents .= "\$password = '" . addslashes($password) . "';\n\n";
        $configContents .= "// Determine base URL dynamically based on the app root.\n";
        $configContents .= "\$root_path = dirname(dirname(\$_SERVER['SCRIPT_NAME']));\n";
        $configContents .= "\$root_path = str_replace('\\\\', '/', \$root_path);\n";
        $configContents .= "\$base_url = (\$root_path === '/' || \$root_path === '.' || \$root_path === '\\') ? '/' : rtrim(\$root_path, '/') . '/';\n\n";
        $configContents .= "try {\n";
        $configContents .= "    \$pdo = new PDO(\"mysql:host=\$host;dbname=\$dbname;charset=utf8mb4\", \$username, \$password);\n";
        $configContents .= "    \$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);\n";
        $configContents .= "    \$pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);\n";
        $configContents .= "} catch (PDOException \$e) {\n";
        $configContents .= "    die('Connection failed: ' . \$e->getMessage());\n";
        $configContents .= "}\n\n";
        $configContents .= "function isLoggedIn() {\n";
        $configContents .= "    return isset(\$_SESSION['user_id']);\n";
        $configContents .= "}\n\n";
        $configContents .= "function isAdmin() {\n";
        $configContents .= "    return isset(\$_SESSION['user_role']) && \$_SESSION['user_role'] === 'admin';\n";
        $configContents .= "}\n\n";
        $configContents .= "function redirect(\$url) {\n";
        $configContents .= "    header(\"Location: \$url\");\n";
        $configContents .= "    exit();\n";
        $configContents .= "}\n";

        if (file_put_contents($configPath, $configContents) === false) {
            $errors[] = "Unable to write to $configPath. Please make sure the file is writable.";
        } else {
            $message = 'Configuration saved successfully to includes/config.php.';
        }
    }
}

$current = [
    'db_host' => $default['db_host'],
    'db_name' => $default['db_name'],
    'db_user' => $default['db_user'],
    'db_pass' => $default['db_pass'],
];

if (file_exists($configPath)) {
    $current['db_host'] = '127.0.0.1';
    $current['db_name'] = 'hostel_ecommerce';
    $current['db_user'] = 'root';
    $current['db_pass'] = 'naveen143';
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST' && file_exists($configPath)) {
    $message = 'Configure the database and save the config file below.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Configure Application</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        .container { max-width: 600px; margin: 0 auto; }
        .panel { border: 1px solid #ddd; padding: 20px; border-radius: 8px; background: #f9f9f9; }
        label { display: block; margin-bottom: 6px; font-weight: bold; }
        input[type=text], input[type=password] { width: 100%; padding: 10px; margin-bottom: 16px; border: 1px solid #ccc; border-radius: 4px; }
        button { padding: 10px 18px; border: none; background: #0073e6; color: #fff; border-radius: 4px; cursor: pointer; }
        .message { margin-bottom: 16px; padding: 12px; border-radius: 4px; }
        .success { background: #e6ffed; border: 1px solid #b6e6bf; color: #2f6627; }
        .error { background: #ffe6e6; border: 1px solid #e6b6b6; color: #701919; }
    </style>
</head>
<body>
    <div class="container">
        <div class="panel">
            <h1>Configure PHP App</h1>
            <?php if ($message): ?>
                <div class="message success"><?php echo htmlspecialchars($message); ?></div>
            <?php endif; ?>
            <?php if ($errors): ?>
                <div class="message error">
                    <ul>
                        <?php foreach ($errors as $error): ?>
                            <li><?php echo htmlspecialchars($error); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>
            <form method="post">
                <label for="db_host">Database Host</label>
                <input type="text" id="db_host" name="db_host" value="<?php echo htmlspecialchars($_POST['db_host'] ?? $current['db_host']); ?>" required>

                <label for="db_name">Database Name</label>
                <input type="text" id="db_name" name="db_name" value="<?php echo htmlspecialchars($_POST['db_name'] ?? $current['db_name']); ?>" required>

                <label for="db_user">Database Username</label>
                <input type="text" id="db_user" name="db_user" value="<?php echo htmlspecialchars($_POST['db_user'] ?? $current['db_user']); ?>" required>

                <label for="db_pass">Database Password</label>
                <input type="password" id="db_pass" name="db_pass" value="<?php echo htmlspecialchars($_POST['db_pass'] ?? $current['db_pass']); ?>">

                <button type="submit">Save Configuration</button>
            </form>
            <p style="margin-top: 16px; color: #555;">This will overwrite <strong>includes/config.php</strong> with the selected database settings.</p>
        </div>
    </div>
</body>
</html>
