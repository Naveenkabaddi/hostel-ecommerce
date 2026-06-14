<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

if (!isAdmin()) {
    redirect('../login.php');
}

$error = '';

// Delete user
if (isset($_GET['delete'])) {
    $delete_id = (int)$_GET['delete'];
    if ($delete_id != 1) { // don't let delete main admin
        $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
        $stmt->execute([$delete_id]);
    }
    redirect('manage-users.php');
}

$users = $pdo->query("SELECT u.*, (SELECT COUNT(*) FROM products WHERE user_id = u.id) as product_count, (SELECT COUNT(*) FROM orders WHERE user_id = u.id) as order_count FROM users u ORDER BY u.created_at DESC")->fetchAll();

$page_title = 'Manage Users';
include '../includes/header.php';
?>

<div class="admin-container">
    <div class="admin-sidebar">
        <h3><i class="fas fa-shield-alt"></i> Admin Panel</h3>
        <a href="index.php"><i class="fas fa-chart-bar"></i> Dashboard</a>
        <a href="manage-users.php" class="active"><i class="fas fa-users"></i> Manage Users</a>
        <a href="manage-products.php"><i class="fas fa-box"></i> Manage Products</a>
        <a href="manage-orders.php"><i class="fas fa-truck"></i> Manage Orders</a>
        <hr style="border-color:var(--border);margin:12px 0;">
        <a href="../index.php"><i class="fas fa-home"></i> Back to Site</a>
    </div>

    <div class="admin-content">
        <h1><i class="fas fa-users"></i> Manage Users</h1>

        <div class="admin-table">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Room</th>
                        <th>Hostel</th>
                        <th>Role</th>
                        <th>Products</th>
                        <th>Orders</th>
                        <th>Joined</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $user): ?>
                        <tr>
                            <td>#<?php echo $user['id']; ?></td>
                            <td><strong><?php echo htmlspecialchars($user['name']); ?></strong></td>
                            <td><?php echo htmlspecialchars($user['email']); ?></td>
                            <td><?php echo htmlspecialchars($user['room_no'] ?? '-'); ?></td>
                            <td><?php echo htmlspecialchars($user['hostel_name'] ?? '-'); ?></td>
                            <td><span class="status-badge <?php echo $user['role'] === 'admin' ? 'confirmed' : 'pending'; ?>"><?php echo ucfirst($user['role']); ?></span></td>
                            <td><?php echo $user['product_count']; ?></td>
                            <td><?php echo $user['order_count']; ?></td>
                            <td><?php echo date('d M Y', strtotime($user['created_at'])); ?></td>
                            <td>
                                <?php if ($user['id'] != 1): ?>
                                    <a href="manage-users.php?delete=<?php echo $user['id']; ?>" class="action-btn delete" onclick="return confirmDelete('Delete this user and all their data?')"><i class="fas fa-trash"></i></a>
                                <?php else: ?>
                                    <span style="color:var(--text-light);font-size:0.85rem;">Protected</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
