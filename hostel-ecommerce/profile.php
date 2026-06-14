<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

if (!isLoggedIn()) {
    redirect('login.php');
}

$user_id = $_SESSION['user_id'];
$success = '';

// Handle profile update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
    $name = trim($_POST['name']);
    $phone = trim($_POST['phone']);
    $room_no = trim($_POST['room_no']);
    $hostel_name = trim($_POST['hostel_name']);

    $stmt = $pdo->prepare("UPDATE users SET name=?, phone=?, room_no=?, hostel_name=? WHERE id=?");
    $stmt->execute([$name, $phone, $room_no, $hostel_name, $user_id]);

    $_SESSION['user_name'] = $name;
    $success = 'Profile updated successfully!';
}

// Handle password change
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['change_password'])) {
    $current = $_POST['current_password'];
    $new = $_POST['new_password'];
    $confirm = $_POST['confirm_password'];

    $stmt = $pdo->prepare("SELECT password FROM users WHERE id = ?");
    $stmt->execute([$user_id]);
    $user_data = $stmt->fetch();

    if (!password_verify($current, $user_data['password'])) {
        $pw_error = 'Current password is incorrect.';
    } elseif (strlen($new) < 6) {
        $pw_error = 'New password must be at least 6 characters.';
    } elseif ($new !== $confirm) {
        $pw_error = 'Passwords do not match.';
    } else {
        $hashed = password_hash($new, PASSWORD_DEFAULT);
        $pdo->prepare("UPDATE users SET password = ? WHERE id = ?")->execute([$hashed, $user_id]);
        $success = 'Password changed successfully!';
    }
}

$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

// Get order count
$stmt = $pdo->prepare("SELECT COUNT(*) FROM orders WHERE user_id = ?");
$stmt->execute([$user_id]);
$order_count = $stmt->fetchColumn();

// Get product count
$stmt = $pdo->prepare("SELECT COUNT(*) FROM products WHERE user_id = ?");
$stmt->execute([$user_id]);
$product_count = $stmt->fetchColumn();

$page_title = 'My Profile';
include 'includes/header.php';
?>

<div class="profile-page">
    <h1 style="font-size:2rem;font-weight:700;margin-bottom:32px;display:flex;align-items:center;gap:12px;">
        <i class="fas fa-id-card"></i> My Profile
    </h1>

    <?php if ($success): ?>
        <div class="alert alert-success"><i class="fas fa-check-circle"></i> <?php echo $success; ?></div>
    <?php endif; ?>
    <?php if (isset($pw_error)): ?>
        <div class="alert alert-danger"><i class="fas fa-exclamation-circle"></i> <?php echo $pw_error; ?></div>
    <?php endif; ?>

    <div class="profile-card">
        <div class="profile-header">
            <div class="profile-avatar">
                <?php echo strtoupper(substr($user['name'], 0, 1)); ?>
            </div>
            <div class="profile-info">
                <h2><?php echo htmlspecialchars($user['name']); ?></h2>
                <p><?php echo htmlspecialchars($user['email']); ?> • Joined <?php echo date('M Y', strtotime($user['created_at'])); ?></p>
                <div style="display:flex;gap:24px;margin-top:12px;">
                    <span><i class="fas fa-shopping-bag"></i> <?php echo $order_count; ?> Orders</span>
                    <span><i class="fas fa-box"></i> <?php echo $product_count; ?> Products</span>
                </div>
            </div>
        </div>

        <form method="POST">
            <div class="profile-details">
                <div class="form-group">
                    <label>Full Name</label>
                    <input type="text" name="name" value="<?php echo htmlspecialchars($user['name']); ?>" required>
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" value="<?php echo htmlspecialchars($user['email']); ?>" readonly style="opacity:0.6;">
                </div>
                <div class="form-group">
                    <label>Phone Number</label>
                    <input type="text" name="phone" value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>">
                </div>
                <div class="form-group">
                    <label>Room Number</label>
                    <input type="text" name="room_no" value="<?php echo htmlspecialchars($user['room_no'] ?? ''); ?>">
                </div>
                <div class="form-group" style="grid-column: 1 / -1;">
                    <label>Hostel Name</label>
                    <input type="text" name="hostel_name" value="<?php echo htmlspecialchars($user['hostel_name'] ?? ''); ?>">
                </div>
            </div>
            <button type="submit" name="update_profile" class="btn btn-primary"><i class="fas fa-save"></i> Save Changes</button>
        </form>

        <form method="POST" style="margin-top:32px;padding-top:32px;border-top:2px solid var(--border);">
            <h3 style="margin-bottom:20px;"><i class="fas fa-lock"></i> Change Password</h3>
            <div class="profile-details">
                <div class="form-group">
                    <label>Current Password</label>
                    <input type="password" name="current_password" required>
                </div>
                <div class="form-group">
                    <label>New Password</label>
                    <input type="password" name="new_password" required minlength="6">
                </div>
                <div class="form-group">
                    <label>Confirm New Password</label>
                    <input type="password" name="confirm_password" required>
                </div>
            </div>
            <button type="submit" name="change_password" class="btn btn-outline"><i class="fas fa-key"></i> Change Password</button>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
